<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Game;
use App\Models\GameEvent;
use App\Models\Holding;
use App\Models\Notification;
use App\Models\Player;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AcceptTradeController extends Controller
{
    /**
     * Handle incoming request to accept a trade or holding partnership notification.
     * POST /news/accept
     */
    public function __invoke(Request $request): RedirectResponse|JsonResponse|Response
    {
        return $this->accept($request);
    }

    /**
     * Process accepting a trade proposal based on notification_id.
     */
    public function accept(Request $request): RedirectResponse|JsonResponse|Response
    {
        // 1. Authenticate active player
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Player not registered'], 401, [
                    'Location' => '/',
                ]);
            }

            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        // 2. Extract notification_id from request body
        $notificationId = $request->input('notification_id');

        if (! is_numeric($notificationId) || (int) $notificationId <= 0) {
            return $this->notFoundResponse($request, 'Id notifica mancante o non valido');
        }

        $notification = Notification::find((int) $notificationId);

        if (! $notification instanceof Notification) {
            return $this->notFoundResponse($request, 'Notifica non trovata');
        }

        $gameId = $this->currentGameId($request, $activePlayer);

        if (
            $gameId !== null
            && $notification->game_id !== null
            && (int) $notification->game_id !== $gameId
        ) {
            return $this->notFoundResponse($request, 'Notifica non trovata');
        }

        // If this is a HOLDING_PARTNERSHIP notification, delegate to HoldingPartnershipController
        if ($notification->type === Notification::TYPE_HOLDING_PARTNERSHIP) {
            return app(HoldingPartnershipController::class)->accept($request);
        }

        // 3. Verify status is PENDING
        if ($notification->status !== Notification::STATUS_PENDING) {
            return $this->errorResponse($request, 'La notifica non è in stato di attesa (stato: '.$notification->status.')', 400);
        }

        // 4. Verify player authorization to accept this notification
        if (! app(NotificationController::class)->canPlayerRespond($activePlayer, $notification)) {
            return $this->errorResponse($request, 'Non sei autorizzato ad accettare questa richiesta', 403);
        }

        // 5. Extract details from notification_id record
        $details = is_array($notification->details) ? $notification->details : [];
        $companyId = (int) ($details['company_id'] ?? 0);
        $quantity = (int) ($details['quantity'] ?? $details['shares'] ?? 0);
        $price = (float) ($details['price'] ?? $details['price_per_share'] ?? 0);
        $totalCost = $quantity * $price;

        $company = $this->findCompanyForGame($notification->game_id, $companyId);
        if (! $company instanceof Company || $quantity <= 0) {
            return $this->errorResponse($request, 'Dettagli della notifica incompleti o non validi per la transazione', 400);
        }

        // 6. Resolve Buyer (sender) and Seller (receiver)
        $buyer = $notification->sender;
        $seller = $notification->receiver;

        if (! $buyer || ! $seller) {
            return $this->errorResponse($request, 'Soggetti della transazione non trovati', 400);
        }

        // Check buyer capital
        if ((float) $buyer->capital < $totalCost) {
            return $this->errorResponse(
                $request,
                "L'acquirente ({$buyer->name}) non dispone di capitale sufficiente (€".number_format($buyer->capital, 2).')',
                400
            );
        }

        // Check seller shares
        $sellerShare = $this->findCompanyShare($seller, $company->id);
        if (! $sellerShare || (int) $sellerShare->quantity < $quantity) {
            return $this->errorResponse(
                $request,
                "Il venditore ({$seller->name}) non possiede le {$quantity} quote richieste di {$company->name}",
                400
            );
        }

        // 7. Execute transaction atomically
        $createdTransaction = DB::transaction(function () use ($notification, $buyer, $seller, $sellerShare, $company, $quantity, $price, $totalCost) {
            // Deduct capital from buyer
            $buyer->decrement('capital', $totalCost);

            // Add capital to seller
            $seller->increment('capital', $totalCost);

            // Deduct shares from seller
            $sellerShare->decrement('quantity', $quantity);

            // Add shares to buyer
            $this->addCompanyShare($buyer, $company->id, $quantity);

            // Update original notification status to ACCEPTED
            $notification->update(['status' => Notification::STATUS_ACCEPTED]);

            // Create Transaction instance
            $gameId = $notification->game_id ?? $buyer->game_id ?? $seller->game_id ?? $this->currentGameId($request, $activePlayer);

            $transaction = Transaction::create([
                'game_id' => $gameId,
                'turn_number' => $notification->turn_number ?? 1,
                'seller_type' => $seller->getMorphClass(),
                'seller_id' => $seller->id,
                'buyer_type' => $buyer->getMorphClass(),
                'buyer_id' => $buyer->id,
                'asset_type' => $company->getMorphClass(),
                'asset_id' => $company->id,
                'price' => $price,
                'quantity' => $quantity,
                'is_nova' => false,
            ]);

            // Log GameEvent
            if (Schema::hasTable('game_events')) {
                GameEvent::create([
                    'game_id' => $gameId,
                    'turn_number' => $notification->turn_number ?? 1,
                    'title' => 'Transazione Completata: Compravendita Quote',
                    'body' => "{$buyer->name} ha acquistato {$quantity} quote di {$company->name} da {$seller->name} per un totale di €".number_format($totalCost, 2, ',', '.').'.',
                ]);
            }

            // Send outcome notification to buyer (without buttons to respond: status ACCEPTED)
            Notification::create([
                'game_id' => $gameId,
                'turn_number' => $notification->turn_number ?? 1,
                'type' => Notification::TYPE_BUY_REQUEST,
                'sender_type' => $seller->getMorphClass(),
                'sender_id' => $seller->id,
                'receiver_type' => $buyer->getMorphClass(),
                'receiver_id' => $buyer->id,
                'status' => Notification::STATUS_ACCEPTED,
                'title' => "Richiesta di acquisto accettata: {$quantity} quote {$company->name}",
                'details' => [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total_price' => $totalCost,
                    'sender_id' => $seller->id,
                    'sender_type' => $seller->getMorphClass(),
                    'receiver_id' => $buyer->id,
                    'receiver_type' => $buyer->getMorphClass(),
                    'outcome' => 'ACCEPTED',
                    'transaction_id' => $transaction->id,
                ],
            ]);

            return $transaction;
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Proposta di acquisto accettata e transazione registrata con successo',
                'transaction' => $createdTransaction,
                'notification' => $notification->fresh(),
            ], 303, ['Location' => '/dashboard']);
        }

        return redirect('/dashboard', 303)->with('success', 'Richiesta di acquisto accettata e transazione completata con successo.');
    }

    /**
     * Locate existing company share for player or holding.
     */
    protected function findCompanyShare(mixed $actor, int $companyId): ?CompanyShare
    {
        if ($actor instanceof Player) {
            return CompanyShare::where('player_id', $actor->id)
                ->where('company_id', $companyId)
                ->first();
        }

        if ($actor instanceof Holding) {
            return CompanyShare::where('holding_id', $actor->id)
                ->where('company_id', $companyId)
                ->first();
        }

        return null;
    }

    /**
     * Increment or create company share for player or holding.
     */
    protected function addCompanyShare(mixed $actor, int $companyId, int $quantity): void
    {
        if ($actor instanceof Player) {
            $share = CompanyShare::firstOrCreate(
                ['player_id' => $actor->id, 'company_id' => $companyId],
                ['holder_type' => 'PLAYER', 'quantity' => 0]
            );
            $share->increment('quantity', $quantity);
        } elseif ($actor instanceof Holding) {
            $share = CompanyShare::firstOrCreate(
                ['holding_id' => $actor->id, 'company_id' => $companyId],
                ['holder_type' => 'HOLDING', 'quantity' => 0]
            );
            $share->increment('quantity', $quantity);
        }
    }

    /**
     * Resolve active player.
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

    /**
     * Standard error response.
     */
    protected function errorResponse(Request $request, string $message, int $statusCode): JsonResponse|RedirectResponse|Response
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message, 'error' => $message], $statusCode, [
                'Location' => '/dashboard',
            ]);
        }

        if ($statusCode === 403) {
            return response($message, 403);
        }

        return redirect('/dashboard', 303)->with('error', $message);
    }

    /**
     * 404 response according to OpenAPI specs.
     */
    protected function notFoundResponse(Request $request, string $message): JsonResponse|RedirectResponse|Response
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], 404);
        }

        return response($message, 404);
    }
}
