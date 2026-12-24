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

class BuySharesController extends Controller
{
    /**
     * Handle invokable purchase request.
     */
    public function __invoke(Request $request, mixed $player_id = null): RedirectResponse|JsonResponse|Response
    {
        return $this->buy($request, $player_id);
    }

    /**
     * Process purchasing shares (from System or via BUY_REQUEST to other players/holdings).
     */
    public function buy(Request $request, mixed $player_id = null): RedirectResponse|JsonResponse|Response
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

        // 2. Parse buyer actor: Player or Holding
        $buyerType = strtoupper((string) ($request->input('buyer_type') ?? 'PLAYER'));
        $buyerId = $request->input('buyer_id');
        $holdingId = $request->input('holding_id') ?? ($buyerType === 'HOLDING' ? $buyerId : null);

        $buyerActor = $activePlayer;

        if ($holdingId && (int) $holdingId > 0) {
            $holding = Holding::find((int) $holdingId);

            if (! $holding instanceof Holding) {
                return $this->errorResponse($request, 'Holding non trovata', 400);
            }

            // Check membership and majority rights (REQ-F06 / REQ-F07)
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
                return $this->errorResponse($request, 'I soci di minoranza non possono effettuare acquisti per conto della holding', 403);
            }

            $buyerActor = $holding;
        }

        // 3. Parse and validate company (must belong to the current game)
        $companyId = $request->input('company_id');
        $company = $this->findCompanyForGame(
            $this->currentGameId($request, $activePlayer),
            $companyId
        );

        if (! $company instanceof Company) {
            return $this->errorResponse($request, 'Azienda non trovata', 400);
        }

        // 4. Parse quantity and price
        $quantity = (int) ($request->input('quantity') ?? $request->input('shares', 0));
        if ($quantity <= 0) {
            return $this->errorResponse($request, 'Quantità di azioni non valida', 400);
        }

        // Determine target_type and receiver
        $targetType = strtoupper((string) ($request->input('target_type') ?? $request->input('traget_type') ?? $request->input('seller_type') ?? ''));
        $receiverId = $request->input('receiver_id') ?? $request->input('seller_id') ?? $request->input('target') ?? $request->input('seller');

        $isSystem = false;
        if ($targetType === 'SYSTEM' || $targetType === 'COMPANY' || $receiverId === 'system' || (empty($targetType) && empty($receiverId))) {
            $isSystem = true;
        }

        // 5. Flow A: Purchase directly from SYSTEM (Creates Transaction, no Notification)
        if ($isSystem) {
            $price = (float) $company->shares_value;
            $marketPriceService = app(MarketPriceService::class);
            $totalCost = $marketPriceService->calculateSystemPurchaseTotal($price, $quantity);

            // Check buyer capital
            if ((float) $buyerActor->capital < $totalCost) {
                return $this->errorResponse($request, 'Capitale insufficiente per completare l\'acquisto', 400);
            }

            // Check available system shares
            if ((int) $company->available_system_shares < $quantity) {
                return $this->errorResponse($request, "Azioni disponibili sul sistema insufficienti (disponibili: {$company->available_system_shares})", 400);
            }

            // Execute transaction
            DB::transaction(function () use ($buyerActor, $company, $quantity, $totalCost, $marketPriceService, $request, $activePlayer) {
                // Deduct capital
                $buyerActor->decrement('capital', $totalCost);

                // Deduct system shares
                $company->decrement('available_system_shares', $quantity);

                // Add shares to buyer
                if ($buyerActor instanceof Player) {
                    $share = CompanyShare::firstOrCreate(
                        ['player_id' => $buyerActor->id, 'company_id' => $company->id],
                        ['holder_type' => 'PLAYER', 'quantity' => 0]
                    );
                    $share->increment('quantity', $quantity);
                } elseif ($buyerActor instanceof Holding) {
                    $share = CompanyShare::firstOrCreate(
                        ['holding_id' => $buyerActor->id, 'company_id' => $company->id],
                        ['holder_type' => 'HOLDING', 'quantity' => 0]
                    );
                    $share->increment('quantity', $quantity);
                }

                // Log game event
                if (Schema::hasTable('game_events')) {
                    GameEvent::create([
                        'game_id' => $company->game_id ?? $buyerActor->game_id,
                        'turn_number' => 1,
                        'title' => 'Acquisto Azioni dal Sistema',
                        'body' => "{$buyerActor->name} ha acquistato {$quantity} azioni di {$company->name} dal sistema per un totale di €".number_format($totalCost, 2, ',', '.').'.',
                    ]);
                }

                // Log transaction
                if (Schema::hasTable('transactions')) {
                    $gameId = $company->game_id ?? $buyerActor->game_id ?? $this->currentGameId($request, $activePlayer);
                    if ($gameId) {
                        Transaction::create([
                            'game_id' => $gameId,
                            'turn_number' => 1,
                            'seller_type' => null,
                            'seller_id' => null,
                            'buyer_type' => $buyerActor->getMorphClass(),
                            'buyer_id' => $buyerActor->id,
                            'asset_type' => $company->getMorphClass(),
                            'asset_id' => $company->id,
                            'price' => round($totalCost / $quantity, 2),
                            'quantity' => $quantity,
                            'is_nova' => false,
                        ]);
                    }
                }

                $marketPriceService->applySystemTrade($company, $quantity, systemIsSeller: true);
            });

            $redirectUrl = $this->resolveRedirectUrl($request, $activePlayer);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Acquistate {$quantity} azioni di {$company->name}",
                    'capital' => $buyerActor->fresh()->capital,
                    'available_shares' => $company->fresh()->available_system_shares,
                ], 303, ['Location' => $redirectUrl]);
            }

            return redirect($redirectUrl, 303)->with('success', "Acquistate {$quantity} azioni di {$company->name} con successo.");
        }

        // 6. Flow B: Purchase from another PLAYER or HOLDING (Sends BUY_REQUEST notification)
        $priceInput = $request->input('price');
        $price = is_numeric($priceInput) && (float) $priceInput > 0
            ? (float) $priceInput
            : (float) $company->shares_value;

        $totalCost = $quantity * $price;

        // Check buyer capital
        if ((float) $buyerActor->capital < $totalCost) {
            return $this->errorResponse($request, 'Capitale insufficiente per inviare la richiesta di acquisto', 400);
        }

        // Resolve seller actor
        $sellerActor = null;
        $resolvedSellerType = ($targetType === 'HOLDING') ? 'HOLDING' : 'PLAYER';
        $resolvedSellerId = (int) $receiverId;

        if ($resolvedSellerType === 'HOLDING') {
            $sellerActor = Holding::find($resolvedSellerId);
        } else {
            $sellerActor = Player::find($resolvedSellerId);
            $resolvedSellerType = 'PLAYER';
        }

        if (! $sellerActor) {
            return $this->errorResponse($request, 'Venditore selezionato non trovato', 400);
        }

        if ($resolvedSellerType === 'PLAYER' && $buyerActor instanceof Player && $sellerActor->id === $buyerActor->id) {
            return $this->errorResponse($request, 'Non puoi inviare una richiesta di acquisto a te stesso', 400);
        }

        // Verify seller has sufficient shares
        $sellerShare = null;
        if ($sellerActor instanceof Player) {
            $sellerShare = CompanyShare::where('player_id', $sellerActor->id)->where('company_id', $company->id)->first();
        } else {
            $sellerShare = CompanyShare::where('holding_id', $sellerActor->id)->where('company_id', $company->id)->first();
        }

        if (! $sellerShare || (int) $sellerShare->quantity < $quantity) {
            return $this->errorResponse($request, "Il venditore selezionato non possiede {$quantity} azioni di {$company->name}", 400);
        }

        // Create BUY_REQUEST notification
        $buyerMorph = ($buyerActor instanceof Holding) ? 'HOLDING' : 'PLAYER';
        $sellerMorph = ($sellerActor instanceof Holding) ? 'HOLDING' : 'PLAYER';

        $notification = Notification::create([
            'game_id' => $company->game_id ?? $activePlayer->game_id,
            'turn_number' => 1,
            'type' => Notification::TYPE_BUY_REQUEST,
            'sender_type' => $buyerMorph,
            'sender_id' => $buyerActor->id,
            'receiver_type' => $sellerMorph,
            'receiver_id' => $sellerActor->id,
            'status' => Notification::STATUS_PENDING,
            'title' => "Richiesta di acquisto: {$quantity} quote {$company->name}",
            'details' => [
                'company_id' => $company->id,
                'company_name' => $company->name,
                'quantity' => $quantity,
                'price' => $price,
                'total_price' => $totalCost,
                'sender_id' => $buyerActor->id,
                'sender_type' => $buyerMorph,
                'receiver_id' => $sellerActor->id,
                'receiver_type' => $sellerMorph,
                'holding_id' => ($buyerActor instanceof Holding) ? $buyerActor->id : null,
            ],
        ]);

        $redirectUrl = $this->resolveRedirectUrl($request, $activePlayer);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Richiesta di acquisto per {$quantity} azioni di {$company->name} inviata a {$sellerActor->name}",
                'notification' => $notification,
            ], 303, ['Location' => $redirectUrl]);
        }

        return redirect($redirectUrl, 303)->with('success', "Richiesta di acquisto per {$quantity} azioni inviata con successo.");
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
