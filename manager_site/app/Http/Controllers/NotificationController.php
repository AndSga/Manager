<?php

namespace App\Http\Controllers;

use App\Models\CompanyShare;
use App\Models\Game;
use App\Models\GameEvent;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Notification;
use App\Models\Player;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    /**
     * Display a list of pending notifications filtered for the authenticated player.
     *
     * - Only pending notifications are selected.
     * - Every player can see "SELL_PROPOSAL" notifications.
     * - Only the receiver can see "BUY_REQUEST" notifications.
     */
    public function index(Request $request): JsonResponse|Response
    {
        $player = $this->resolveActivePlayer($request);

        if (! $player instanceof Player) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Player not registered'], 401);
            }

            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        $holdingIds = $player->holdings()->pluck('holdings.id')->all();
        $gameId = $this->currentGameId($request, $player);

        // 1. Fetch only pending notifications for the current game
        $pendingNotifications = Notification::query()
            ->where('status', Notification::STATUS_PENDING)
            ->when($gameId === null, fn ($query) => $query->whereNull('game_id'))
            ->when($gameId !== null, fn ($query) => $query->where('game_id', $gameId))
            ->with(['sender', 'receiver'])
            ->orderBy('id', 'desc')
            ->get();

        // 2. Filter notifications based on type for the current player
        $filtered = $pendingNotifications->filter(function (Notification $notif) use ($player, $holdingIds) {
            if ($notif->type === Notification::TYPE_SELL_PROPOSAL) {
                // Every player can see SELL_PROPOSAL
                return true;
            }

            if ($notif->type === Notification::TYPE_BUY_REQUEST || $notif->type === Notification::TYPE_HOLDING_PARTNERSHIP) {
                // Only the receiver can see BUY_REQUEST or HOLDING_PARTNERSHIP (or the sender)
                $isDirectReceiver = ($notif->receiver_type === 'PLAYER' || $notif->receiver_type === Player::class)
                    && (int) $notif->receiver_id === (int) $player->id;

                $isHoldingReceiver = ($notif->receiver_type === 'HOLDING' || $notif->receiver_type === Holding::class)
                    && in_array((int) $notif->receiver_id, $holdingIds, true);

                $isSender = ($notif->sender_type === 'PLAYER' || $notif->sender_type === Player::class)
                    && (int) $notif->sender_id === (int) $player->id;

                return $isDirectReceiver || $isHoldingReceiver || $isSender;
            }

            return true;
        })->values();

        // 3. Map notifications with permissions and details
        $data = $filtered->map(function (Notification $notif) use ($player) {
            return [
                'id' => $notif->id,
                'game_id' => $notif->game_id,
                'turn_number' => $notif->turn_number,
                'type' => $notif->type,
                'sender_type' => $notif->sender_type,
                'sender_id' => $notif->sender_id,
                'sender_name' => $notif->sender ? ($notif->sender->name ?? 'Sistema') : 'Sistema',
                'receiver_type' => $notif->receiver_type,
                'receiver_id' => $notif->receiver_id,
                'status' => $notif->status,
                'title' => $notif->title,
                'details' => $notif->details ?? [],
                'can_respond' => $this->canPlayerRespond($player, $notif),
                'created_at' => $notif->created_at?->toDateTimeString(),
            ];
        });

        return response()->json($data);
    }

    /**
     * Check if there are any new pending notifications for the authenticated player as receiver.
     * Used exclusively for the on-screen notification overlay ("Hai una nuova notifica").
     * Explicitly ignores game_events.
     */
    public function checkOverlay(Request $request): JsonResponse
    {
        $player = $this->resolveActivePlayer($request);

        if (! $player instanceof Player) {
            return response()->json(['message' => 'Player not registered'], 401);
        }

        $holdingIds = $player->holdings()->pluck('holdings.id')->all();
        $gameId = $this->currentGameId($request, $player);

        // Query only notifications in PENDING status for the current game
        $pending = Notification::query()
            ->where('status', Notification::STATUS_PENDING)
            ->when($gameId === null, fn ($query) => $query->whereNull('game_id'))
            ->when($gameId !== null, fn ($query) => $query->where('game_id', $gameId))
            ->with(['sender', 'receiver'])
            ->orderBy('id', 'desc')
            ->get();

        // Filter where player is designated receiver (or member of receiver holding, or public SELL_PROPOSAL)
        $receiverNotifications = $pending->filter(function (Notification $notif) use ($player, $holdingIds) {
            if ($notif->type === Notification::TYPE_SELL_PROPOSAL) {
                // Public sell proposal is received by all players except the seller themselves
                $isSeller = ($notif->sender_type === 'PLAYER' || $notif->sender_type === Player::class)
                    && (int) $notif->sender_id === (int) $player->id;

                return ! $isSeller;
            }

            if ($notif->type === Notification::TYPE_BUY_REQUEST || $notif->type === Notification::TYPE_HOLDING_PARTNERSHIP) {
                $isDirectReceiver = ($notif->receiver_type === 'PLAYER' || $notif->receiver_type === Player::class)
                    && (int) $notif->receiver_id === (int) $player->id;

                $isHoldingReceiver = ($notif->receiver_type === 'HOLDING' || $notif->receiver_type === Holding::class)
                    && in_array((int) $notif->receiver_id, $holdingIds, true);

                return $isDirectReceiver || $isHoldingReceiver;
            }

            $isDirectReceiver = ($notif->receiver_type === 'PLAYER' || $notif->receiver_type === Player::class)
                && (int) $notif->receiver_id === (int) $player->id;

            return $isDirectReceiver;
        })->values();

        $latest = $receiverNotifications->first();

        return response()->json([
            'success' => true,
            'has_new_notification' => $receiverNotifications->isNotEmpty(),
            'message' => $receiverNotifications->isNotEmpty() ? 'Hai una nuova notifica' : null,
            'count' => $receiverNotifications->count(),
            'latest_notification_id' => $latest?->id,
            'latest_title' => $latest?->title,
        ]);
    }

    /**
     * Display the specified notification with detailed JSON structure.
     */
    public function show(Request $request, Notification $notification): JsonResponse|Response
    {
        $player = $this->resolveActivePlayer($request);

        if (! $player instanceof Player) {
            return response()->json(['message' => 'Player not registered'], 401);
        }

        $gameId = $this->currentGameId($request, $player);

        if (
            $gameId !== null
            && $notification->game_id !== null
            && (int) $notification->game_id !== $gameId
        ) {
            return response()->json(['message' => 'Notifica non trovata'], 404);
        }

        // Authorization check for visibility
        if ($notification->type === Notification::TYPE_BUY_REQUEST || $notification->type === Notification::TYPE_HOLDING_PARTNERSHIP) {
            $holdingIds = $player->holdings()->pluck('holdings.id')->all();

            $isDirectReceiver = ($notification->receiver_type === 'PLAYER' || $notification->receiver_type === Player::class)
                && (int) $notification->receiver_id === (int) $player->id;

            $isHoldingReceiver = ($notification->receiver_type === 'HOLDING' || $notification->receiver_type === Holding::class)
                && in_array((int) $notification->receiver_id, $holdingIds, true);

            $isSender = ($notification->sender_type === 'PLAYER' || $notification->sender_type === Player::class)
                && (int) $notification->sender_id === (int) $player->id;

            if (! $isDirectReceiver && ! $isHoldingReceiver && ! $isSender) {
                return response()->json(['message' => 'Non autorizzato a visualizzare questa notifica'], 403);
            }
        }

        $canRespond = $this->canPlayerRespond($player, $notification);

        return response()->json([
            'id' => $notification->id,
            'game_id' => $notification->game_id,
            'turn_number' => $notification->turn_number,
            'type' => $notification->type,
            'sender_type' => $notification->sender_type,
            'sender_id' => $notification->sender_id,
            'sender_name' => $notification->sender ? ($notification->sender->name ?? 'Sistema') : 'Sistema',
            'receiver_type' => $notification->receiver_type,
            'receiver_id' => $notification->receiver_id,
            'status' => $notification->status,
            'title' => $notification->title,
            'details' => $notification->details ?? [],
            'can_respond' => $canRespond,
            'created_at' => $notification->created_at?->toDateTimeString(),
        ]);
    }

    /**
     * Respond to a BUY_REQUEST notification with Accept or Decline.
     */
    public function respond(Request $request, Notification $notification): JsonResponse|RedirectResponse|Response
    {
        $player = $this->resolveActivePlayer($request);

        if (! $player instanceof Player) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Player not registered'], 401);
            }

            return response('Player not registered', 401, ['Location' => '/']);
        }

        $gameId = $this->currentGameId($request, $player);

        if (
            $gameId !== null
            && $notification->game_id !== null
            && (int) $notification->game_id !== $gameId
        ) {
            return $request->wantsJson()
                ? response()->json(['message' => 'Notifica non trovata'], 404)
                : response('Notifica non trovata', 404);
        }

        // Verify status is PENDING
        if ($notification->status !== Notification::STATUS_PENDING) {
            $msg = 'La notifica non è più in stato di attesa (stato attuale: '.$notification->status.')';
            if ($request->wantsJson()) {
                return response()->json(['message' => $msg], 400);
            }

            return redirect('/news')->with('error', $msg);
        }

        // Authorize responding player
        if (! $this->canPlayerRespond($player, $notification)) {
            $msg = 'Non sei autorizzato ad accettare o rifiutare questa richiesta';
            if ($request->wantsJson()) {
                return response()->json(['message' => $msg], 403);
            }

            return response($msg, 403);
        }

        $action = strtolower((string) ($request->input('action') ?? ''));

        if (! in_array($action, ['accept', 'decline', 'rifiuta', 'accetta'], true)) {
            $msg = 'Azione non valida. Utilizzare "accept" o "decline"';
            if ($request->wantsJson()) {
                return response()->json(['message' => $msg], 400);
            }

            return redirect('/news')->with('error', $msg);
        }

        // Handle Decline
        if ($action === 'decline' || $action === 'rifiuta') {
            $notification->update(['status' => Notification::STATUS_REJECTED]);

            if ($notification->type === Notification::TYPE_HOLDING_PARTNERSHIP) {
                $details = is_array($notification->details) ? $notification->details : [];
                $proposalId = $details['proposal_id'] ?? null;
                if ($proposalId) {
                    Notification::where('type', Notification::TYPE_HOLDING_PARTNERSHIP)
                        ->where('details->proposal_id', $proposalId)
                        ->where('status', Notification::STATUS_PENDING)
                        ->update(['status' => Notification::STATUS_CANCELLED]);
                }

                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Richiesta di partnership rifiutata',
                        'notification' => $notification->fresh(),
                    ]);
                }

                return redirect('/news')->with('success', 'Richiesta di partnership rifiutata.');
            }

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Richiesta di acquisto rifiutata',
                    'notification' => $notification->fresh(),
                ]);
            }

            return redirect('/news')->with('success', 'Richiesta di acquisto rifiutata.');
        }

        // Handle Accept for HOLDING_PARTNERSHIP
        if ($notification->type === Notification::TYPE_HOLDING_PARTNERSHIP) {
            $notification->update(['status' => Notification::STATUS_ACCEPTED]);

            $details = is_array($notification->details) ? $notification->details : [];
            $proposalId = $details['proposal_id'] ?? null;
            $allAccepted = false;
            $createdHolding = null;

            if ($proposalId) {
                $proposalNotifications = Notification::where('type', Notification::TYPE_HOLDING_PARTNERSHIP)
                    ->where('details->proposal_id', $proposalId)
                    ->get();

                $stillPending = $proposalNotifications->where('status', '!=', Notification::STATUS_ACCEPTED)->count();

                if ($stillPending === 0) {
                    $allAccepted = true;
                    // Every chosen partner has accepted! Create holding in database.
                    $createdHolding = HoldingController::finalizeHoldingCreation($notification);
                }
            }

            $holdingName = $details['holding_name'] ?? 'Holding';

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $allAccepted
                        ? "Richiesta di partnership accettata. Tutti i soci hanno confermato: Holding '{$holdingName}' costituita con successo!"
                        : 'Richiesta di partnership accettata. In attesa della conferma degli altri soci.',
                    'holding_created' => $allAccepted,
                    'holding' => $createdHolding,
                    'notification' => $notification->fresh(),
                ]);
            }

            return redirect('/news')->with(
                'success',
                $allAccepted
                    ? "Richiesta di partnership accettata. Tutti i soci hanno confermato: Holding '{$holdingName}' costituita!"
                    : 'Richiesta di partnership accettata. In attesa della conferma degli altri soci.'
            );
        }

        // Handle Accept for BUY_REQUEST
        $details = is_array($notification->details) ? $notification->details : [];
        $companyId = $details['company_id'] ?? null;
        $quantity = (int) ($details['quantity'] ?? $details['shares'] ?? 0);
        $price = (float) ($details['price'] ?? $details['price_per_share'] ?? 0);
        $totalCost = $quantity * $price;

        if (! $companyId || $quantity <= 0) {
            $msg = 'Dettagli della notifica incompleti o non validi per completare la transazione';
            if ($request->wantsJson()) {
                return response()->json(['message' => $msg], 400);
            }

            return redirect('/news')->with('error', $msg);
        }

        // Resolve Buyer (sender of BUY_REQUEST) and Seller (receiver of BUY_REQUEST)
        $buyer = $notification->sender;
        $seller = $notification->receiver;

        if (! $buyer || ! $seller) {
            $msg = 'Soggetti della transazione non trovati';
            if ($request->wantsJson()) {
                return response()->json(['message' => $msg], 400);
            }

            return redirect('/news')->with('error', $msg);
        }

        // Validate Buyer capital
        if ((float) $buyer->capital < $totalCost) {
            $msg = "L'acquirente ({$buyer->name}) non dispone di capitale sufficiente (€".number_format($buyer->capital, 2).') per completare l\'acquisto (€'.number_format($totalCost, 2).')';
            if ($request->wantsJson()) {
                return response()->json(['message' => $msg], 400);
            }

            return redirect('/news')->with('error', $msg);
        }

        // Validate Seller shares
        $sellerShare = $this->findCompanyShare($seller, (int) $companyId);
        if (! $sellerShare || $sellerShare->quantity < $quantity) {
            $msg = "Il venditore ({$seller->name}) non possiede le {$quantity} quote richieste dell'azienda #{$companyId}";
            if ($request->wantsJson()) {
                return response()->json(['message' => $msg], 400);
            }

            return redirect('/news')->with('error', $msg);
        }

        // Execute transaction atomically
        DB::transaction(function () use ($notification, $buyer, $seller, $sellerShare, $companyId, $quantity, $totalCost) {
            // 1. Deduct capital from buyer
            $buyer->decrement('capital', $totalCost);

            // 2. Add capital to seller
            $seller->increment('capital', $totalCost);

            // 3. Deduct shares from seller
            $sellerShare->decrement('quantity', $quantity);

            // 4. Add shares to buyer
            $this->addCompanyShare($buyer, (int) $companyId, $quantity);

            // 5. Update notification status
            $notification->update(['status' => Notification::STATUS_ACCEPTED]);

            // 6. Record GameEvent
            if (Schema::hasTable('game_events')) {
                $company = $this->findCompanyForGame($notification->game_id, $companyId);
                $companyName = $company ? $company->name : "Azienda #{$companyId}";

                GameEvent::create([
                    'game_id' => $notification->game_id,
                    'turn_number' => $notification->turn_number ?? 1,
                    'title' => 'Transazione Completata: Compravendita Quote',
                    'body' => "{$buyer->name} ha acquistato {$quantity} quote di {$companyName} da {$seller->name} per un totale di €".number_format($totalCost, 2, ',', '.').'.',
                ]);
            }

            // 7. Record Transaction
            if (Schema::hasTable('transactions')) {
                $gameId = $notification->game_id ?? $buyer->game_id ?? $seller->game_id;
                if ($gameId) {
                    $pricePerShare = $quantity > 0 ? ($totalCost / $quantity) : (float) ($company->shares_value ?? 0);
                    Transaction::create([
                        'game_id' => $gameId,
                        'turn_number' => $notification->turn_number ?? 1,
                        'seller_type' => $seller->getMorphClass(),
                        'seller_id' => $seller->id,
                        'buyer_type' => $buyer->getMorphClass(),
                        'buyer_id' => $buyer->id,
                        'asset_type' => $company ? $company->getMorphClass() : (new \App\Models\Company)->getMorphClass(),
                        'asset_id' => (int) $companyId,
                        'price' => $pricePerShare,
                        'quantity' => $quantity,
                        'is_nova' => false,
                    ]);
                }
            }
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Richiesta di acquisto accettata e transazione completata con successo',
                'notification' => $notification->fresh(),
            ]);
        }

        return redirect('/news')->with('success', 'Richiesta di acquisto accettata e quote trasferite con successo.');
    }

    /**
     * Check if a player is authorized to accept/decline a notification.
     */
    public function canPlayerRespond(Player $player, Notification $notification): bool
    {
        if ($notification->status !== Notification::STATUS_PENDING) {
            return false;
        }

        if ($notification->type === Notification::TYPE_HOLDING_PARTNERSHIP) {
            return ($notification->receiver_type === 'PLAYER' || $notification->receiver_type === Player::class)
                && (int) $notification->receiver_id === (int) $player->id;
        }

        if ($notification->type !== Notification::TYPE_BUY_REQUEST) {
            return false;
        }

        // Case 1: Receiver is directly a Player
        if ($notification->receiver_type === 'PLAYER' || $notification->receiver_type === Player::class) {
            return (int) $notification->receiver_id === (int) $player->id;
        }

        // Case 2: Receiver is a Holding
        if ($notification->receiver_type === 'HOLDING' || $notification->receiver_type === Holding::class) {
            $membership = HoldingMember::where('holding_id', $notification->receiver_id)
                ->where('player_id', $player->id)
                ->first();

            if (! $membership) {
                return false;
            }

            // Find highest share percentage among other partners
            $maxOtherPercentage = HoldingMember::where('holding_id', $notification->receiver_id)
                ->where('player_id', '!=', $player->id)
                ->max('own_percentage');

            $maxOtherPercentage = $maxOtherPercentage !== null ? (float) $maxOtherPercentage : 0.0;

            // Majority or equal partners can respond directly; minority partners cannot
            return (float) $membership->own_percentage >= $maxOtherPercentage;
        }

        return false;
    }

    /**
     * Find company share for a Player or Holding.
     */
    protected function findCompanyShare(mixed $holder, int $companyId): ?CompanyShare
    {
        if ($holder instanceof Player) {
            return CompanyShare::where('player_id', $holder->id)
                ->where('company_id', $companyId)
                ->first();
        }

        if ($holder instanceof Holding) {
            return CompanyShare::where('holding_id', $holder->id)
                ->where('company_id', $companyId)
                ->first();
        }

        return null;
    }

    /**
     * Add company shares to a Player or Holding.
     */
    protected function addCompanyShare(mixed $holder, int $companyId, int $quantity): void
    {
        if ($holder instanceof Player) {
            $share = CompanyShare::firstOrCreate(
                ['player_id' => $holder->id, 'company_id' => $companyId],
                ['holder_type' => 'PLAYER', 'quantity' => 0]
            );
            $share->increment('quantity', $quantity);
        } elseif ($holder instanceof Holding) {
            $share = CompanyShare::firstOrCreate(
                ['holding_id' => $holder->id, 'company_id' => $companyId],
                ['holder_type' => 'HOLDING', 'quantity' => 0]
            );
            $share->increment('quantity', $quantity);
        }
    }

    /**
     * Resolve the active authenticated player from session or headers/query.
     */
    protected function resolveActivePlayer(Request $request): ?Player
    {
        $playerId = null;

        if ($request->hasSession()) {
            $playerId = $request->session()->get('player_id');
        }

        if (! $playerId) {
            $playerId = $request->header('X-Player-Id') ?? $request->query('player_id');
        }

        if (! $playerId) {
            return null;
        }

        $player = Player::find($playerId);

        return $player instanceof Player ? $player : null;
    }
}
