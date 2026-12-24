<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Game;
use App\Models\GameEvent;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Notification;
use App\Models\Player;
use App\Models\Transaction;
use App\Services\MarketPriceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SellSharesController extends Controller
{
    /**
     * Handle invokable sell request.
     */
    public function __invoke(Request $request, mixed $player_id = null): RedirectResponse|JsonResponse|Response
    {
        return $this->sell($request, $player_id);
    }

    /**
     * Process selling shares (directly to System or proposing to other players).
     */
    public function sell(Request $request, mixed $player_id = null): RedirectResponse|JsonResponse|Response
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

        // 2. Parse seller actor: Player or Holding
        $holdingId = $request->input('holding_id');
        $sellerType = strtoupper((string) ($request->input('seller_type') ?? ($holdingId ? 'HOLDING' : 'PLAYER')));
        $sellerId = $request->input('seller_id') ?? $holdingId;

        $sellerActor = $activePlayer;

        if ($holdingId || $sellerType === 'HOLDING') {
            $resolvedHoldingId = (int) ($holdingId ?? $sellerId);
            $holding = Holding::find($resolvedHoldingId);

            if (! $holding instanceof Holding) {
                return $this->errorResponse($request, 'Holding non trovata', 400);
            }

            // Check membership and majority rights (REQ-F06 / REQ-F08)
            $membership = HoldingMember::where('holding_id', $holding->id)
                ->where('player_id', $activePlayer->id)
                ->first();

            if (! $membership) {
                return $this->errorResponse($request, 'Non sei membro della holding selezionata', 403);
            }

            $maxOther = HoldingMember::where('holding_id', $holding->id)
                ->where('player_id', '!=', $activePlayer->id)
                ->max('own_percentage') ?? 0.0;

            if ((float) $membership->own_percentage < (float) $maxOther) {
                return $this->errorResponse($request, 'I soci di minoranza non possono vendere quote della holding', 403);
            }

            $sellerActor = $holding;
        }

        // 3. Parse and validate company (must belong to the current game)
        $companyId = $request->input('company_id') ?? $request->input('sell_company_id');
        $company = $this->findCompanyForGame(
            $this->currentGameId($request, $activePlayer),
            $companyId
        );

        if (! $company instanceof Company) {
            return $this->errorResponse($request, 'Azienda non trovata', 400);
        }

        // 4. Parse quantity
        $quantity = (int) ($request->input('quantity') ?? $request->input('shares') ?? $request->input('sell_shares', 0));
        if ($quantity <= 0) {
            return $this->errorResponse($request, 'Quantità di azioni non valida', 400);
        }

        // 5. Verify seller actually owns at least $quantity shares of this company
        $sellerShare = null;
        if ($sellerActor instanceof Player) {
            $sellerShare = CompanyShare::where('player_id', $sellerActor->id)
                ->where('company_id', $company->id)
                ->first();
        } else {
            $sellerShare = CompanyShare::where('holding_id', $sellerActor->id)
                ->where('company_id', $company->id)
                ->first();
        }

        if (! $sellerShare || (int) $sellerShare->quantity < $quantity) {
            return $this->errorResponse($request, 'Azioni insufficienti da vendere (possedute: '.($sellerShare ? $sellerShare->quantity : 0).')', 400);
        }

        // 6. Determine target: System vs Other Players / Holdings (Proposal)
        $targetType = strtoupper((string) ($request->input('target_type') ?? $request->input('traget_type') ?? $request->input('buyer_type') ?? ''));
        $receiverId = $request->input('receiver_id') ?? $request->input('buyer_id') ?? $request->input('buyer') ?? $request->input('target');

        $isSystem = false;
        if ($targetType === 'SYSTEM' || $targetType === 'COMPANY' || $receiverId === 'system' || (empty($targetType) && empty($receiverId))) {
            $isSystem = true;
        }

        // Flow A: Selling directly to SYSTEM (Creates Transaction, no Notification)
        if ($isSystem) {
            // System purchase proceeds use the geometric price curve.
            $pricePerShare = (float) $company->shares_value;
            $marketPriceService = app(MarketPriceService::class);
            $totalProceeds = $marketPriceService->calculateSystemSaleTotal($pricePerShare, $quantity);

            DB::transaction(function () use ($sellerActor, $company, $sellerShare, $quantity, $totalProceeds, $marketPriceService, $request, $activePlayer) {
                // Deduct shares from seller
                $sellerShare->decrement('quantity', $quantity);

                // Add capital to seller
                $sellerActor->increment('capital', $totalProceeds);

                // Return shares to system available shares
                $company->increment('available_system_shares', $quantity);

                // Log event
                if (Schema::hasTable('game_events')) {
                    GameEvent::create([
                        'game_id' => $company->game_id ?? $sellerActor->game_id,
                        'turn_number' => 1,
                        'title' => 'Vendita Azioni al Sistema',
                        'body' => "{$sellerActor->name} ha venduto {$quantity} azioni di {$company->name} al sistema per un totale di €".number_format($totalProceeds, 2, ',', '.').'.',
                    ]);
                }

                // Log transaction
                if (Schema::hasTable('transactions')) {
                    $gameId = $company->game_id ?? $sellerActor->game_id ?? $this->currentGameId($request, $activePlayer);
                    if ($gameId) {
                        Transaction::create([
                            'game_id' => $gameId,
                            'turn_number' => 1,
                            'seller_type' => $sellerActor->getMorphClass(),
                            'seller_id' => $sellerActor->id,
                            'buyer_type' => null,
                            'buyer_id' => null,
                            'asset_type' => $company->getMorphClass(),
                            'asset_id' => $company->id,
                            'price' => round($totalProceeds / $quantity, 2),
                            'quantity' => $quantity,
                            'is_nova' => false,
                        ]);
                    }
                }

                $marketPriceService->applySystemTrade($company, $quantity, systemIsSeller: false);
            });

            $redirectUrl = $this->resolveRedirectUrl($request, $activePlayer);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Vendute {$quantity} azioni di {$company->name} al sistema",
                    'capital' => $sellerActor->fresh()->capital,
                    'remaining_shares' => $sellerShare->fresh()->quantity,
                ], 303, ['Location' => $redirectUrl]);
            }

            return redirect($redirectUrl, 303)->with('success', "Vendute {$quantity} azioni di {$company->name} al sistema con successo.");
        }

        // Flow B: Selling to PLAYER or HOLDING / Proposal (Creates Notification only, no Transaction)
        $priceInput = $request->input('price') ?? $request->input('sell_price');
        $pricePerShare = is_numeric($priceInput) && (float) $priceInput > 0
            ? (float) $priceInput
            : (float) $company->shares_value;

        $totalValue = $quantity * $pricePerShare;
        $sellerMorph = ($sellerActor instanceof Holding) ? 'HOLDING' : 'PLAYER';

        $resolvedReceiverType = ($targetType === 'HOLDING') ? 'HOLDING' : (($targetType === 'PLAYER' || (is_numeric($receiverId) && $receiverId !== 'proposal')) ? 'PLAYER' : null);
        $resolvedReceiverId = is_numeric($receiverId) ? (int) $receiverId : null;

        if ($resolvedReceiverId !== null) {
            $targetEntity = ($resolvedReceiverType === 'HOLDING')
                ? Holding::find($resolvedReceiverId)
                : Player::find($resolvedReceiverId);

            if (! $targetEntity) {
                return $this->errorResponse($request, 'Destinatario non trovato', 400);
            }

            if ($resolvedReceiverType === 'PLAYER' && $sellerActor instanceof Player && $targetEntity->id === $sellerActor->id) {
                return $this->errorResponse($request, 'Non puoi inviare una proposta a te stesso', 400);
            }
        }

        // Send SELL_PROPOSAL notification (REQ-F05 & REQ-F08)
        $notification = Notification::create([
            'game_id' => $company->game_id ?? $activePlayer->game_id,
            'turn_number' => 1,
            'type' => Notification::TYPE_SELL_PROPOSAL,
            'sender_type' => $sellerMorph,
            'sender_id' => $sellerActor->id,
            'receiver_type' => $resolvedReceiverType,
            'receiver_id' => $resolvedReceiverId,
            'status' => Notification::STATUS_PENDING,
            'title' => "Proposta di vendita: {$quantity} quote {$company->name}",
            'details' => [
                'company_id' => $company->id,
                'company_name' => $company->name,
                'quantity' => $quantity,
                'price' => $pricePerShare,
                'total_price' => $totalValue,
                'sender_id' => $sellerActor->id,
                'sender_type' => $sellerMorph,
                'receiver_id' => $resolvedReceiverId,
                'receiver_type' => $resolvedReceiverType,
                'target_type' => $targetType ?: ($resolvedReceiverId ? 'PLAYER' : null),
                'holding_id' => ($sellerActor instanceof Holding) ? $sellerActor->id : null,
            ],
        ]);

        $redirectUrl = $this->resolveRedirectUrl($request, $activePlayer);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Proposta di vendita per {$quantity} azioni di {$company->name} pubblicata nella sezione News",
                'notification' => $notification,
            ], 303, ['Location' => $redirectUrl]);
        }

        return redirect($redirectUrl, 303)->with('success', 'Proposta di vendita pubblicata con successo nella sezione Notizie.');
    }

    /**
     * Resolve appropriate redirect target.
     */
    protected function resolveRedirectUrl(Request $request, Player $player): string
    {
        if ($request->is('*SharesMovement*')) {
            return "/{$player->id}/SharesMovement";
        }

        return '/operations';
    }

    /**
     * Return error response compliant with OpenAPI specs.
     */
    protected function errorResponse(Request $request, string $message, int $statusCode): JsonResponse|RedirectResponse|Response
    {
        $activePlayer = $this->resolveActivePlayer($request);
        $redirectUrl = $activePlayer ? $this->resolveRedirectUrl($request, $activePlayer) : '/operations';

        if ($request->wantsJson()) {
            return response()->json(['message' => $message, 'error' => $message], $statusCode, [
                'Location' => $statusCode === 401 ? '/' : $redirectUrl,
            ]);
        }

        if ($statusCode === 401) {
            return response($message, $statusCode, [
                'Location' => '/',
            ]);
        }

        if ($statusCode === 403) {
            return response($message, $statusCode, [
                'Location' => $redirectUrl,
            ]);
        }

        return redirect($redirectUrl, 303)->with('error', $message);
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
