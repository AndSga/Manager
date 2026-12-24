<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\NovaToken;
use App\Models\Player;
use App\Models\Transaction;
use App\Services\NovaMarketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NovaMarketController extends Controller
{
    public function buy(Request $request): JsonResponse|RedirectResponse
    {
        $activePlayer = $this->resolveActivePlayer($request);
        if (! $activePlayer instanceof Player) {
            return $this->error($request, 'Player not registered', 401);
        }

        $quantity = (int) ($request->input('quantity') ?? $request->input('nova_quantity') ?? $request->input('nova_number') ?? 0);
        $priceInput = $request->input('price');
        $sellerType = strtoupper((string) ($request->input('seller_type') ?? $request->input('target_type') ?? 'SYSTEM'));
        $sellerId = (int) ($request->input('seller_id') ?? $request->input('receiver_id') ?? 0);

        if ($quantity <= 0) {
            return $this->error($request, 'Quantità NOVA non valida', 422);
        }

        $nova = NovaToken::where('game_id', $activePlayer->game_id)->first();
        if (! $nova instanceof NovaToken) {
            $nova = NovaToken::whereNull('game_id')->first();
        }
        if (! $nova instanceof NovaToken) {
            return $this->error($request, 'Mercato NOVA non disponibile', 404);
        }

        $buyerActor = $this->resolveActor(
            $activePlayer,
            strtoupper((string) ($request->input('buyer_type') ?? 'PLAYER')),
            $request->input('holding_id') ?? $request->input('buyer_id'),
        );
        if (! $buyerActor instanceof Player && ! $buyerActor instanceof Holding) {
            return $this->error($request, 'Acquirente NOVA non valido', 422);
        }

        if (in_array($sellerType, ['SYSTEM', 'COMPANY', ''], true)) {
            $price = (float) $nova->price;
            $novaMarketService = app(NovaMarketService::class);
            $total = $novaMarketService->calculateSystemPurchaseTotal($price, $quantity);
            if ((float) $buyerActor->capital < $total) {
                return $this->error($request, 'Capitale insufficiente', 422);
            }
            if ($nova->available_quantity < $quantity) {
                return $this->error($request, 'NOVA disponibili insufficienti', 422);
            }

            DB::transaction(function () use ($buyerActor, $nova, $quantity, $total, $novaMarketService, $activePlayer) {
                $buyerActor->decrement('capital', $total);
                $buyerActor->increment('nova_tokens', $quantity);
                $nova->decrement('quantity', $quantity);
                $nova->decrement('available_quantity', $quantity);

                Transaction::create([
                    'game_id' => $nova->game_id,
                    'turn_number' => $activePlayer->game?->current_turn ?? 1,
                    'seller_type' => null,
                    'seller_id' => null,
                    'buyer_type' => $buyerActor->getMorphClass(),
                    'buyer_id' => $buyerActor->id,
                    'asset_type' => $nova->getMorphClass(),
                    'asset_id' => $nova->id,
                    'price' => round($total / $quantity, 2),
                    'quantity' => $quantity,
                    'is_nova' => true,
                ]);

                $novaMarketService->applySystemTrade($nova, $quantity, true);
            });

            return $this->success($request, "Acquistati {$quantity} NOVA dal sistema.");
        }

        $sellerActor = $sellerType === 'HOLDING'
            ? Holding::find($sellerId)
            : Player::find($sellerId);
        if (! $sellerActor instanceof Player && ! $sellerActor instanceof Holding) {
            return $this->error($request, 'Venditore NOVA non valido', 422);
        }
        if ($sellerActor->is($buyerActor)) {
            return $this->error($request, 'Non puoi acquistare NOVA da te stesso', 422);
        }
        if (! is_numeric($priceInput) || (float) $priceInput <= 0) {
            return $this->error($request, 'Prezzo NOVA non valido', 422);
        }

        $price = (float) $priceInput;
        $total = $price * $quantity;
        if ((float) $buyerActor->capital < $total) {
            return $this->error($request, 'Capitale insufficiente', 422);
        }
        if ((int) $sellerActor->nova_tokens < $quantity) {
            return $this->error($request, 'Venditore NOVA insufficiente', 422);
        }

        DB::transaction(function () use ($buyerActor, $sellerActor, $nova, $quantity, $total, $price, $activePlayer) {
            $sellerActor->increment('capital', $total);
            $sellerActor->decrement('nova_tokens', $quantity);
            $buyerActor->decrement('capital', $total);
            $buyerActor->increment('nova_tokens', $quantity);

            Transaction::create([
                'game_id' => $nova->game_id,
                'turn_number' => $activePlayer->game?->current_turn ?? 1,
                'seller_type' => $sellerActor->getMorphClass(),
                'seller_id' => $sellerActor->id,
                'buyer_type' => $buyerActor->getMorphClass(),
                'buyer_id' => $buyerActor->id,
                'asset_type' => $nova->getMorphClass(),
                'asset_id' => $nova->id,
                'price' => $price,
                'quantity' => $quantity,
                'is_nova' => true,
            ]);
        });

        return $this->success($request, "Acquistati {$quantity} NOVA da {$sellerActor->name}.");
    }

    public function sell(Request $request): JsonResponse|RedirectResponse
    {
        $activePlayer = $this->resolveActivePlayer($request);
        if (! $activePlayer instanceof Player) {
            return $this->error($request, 'Player not registered', 401);
        }

        $quantity = (int) ($request->input('quantity') ?? $request->input('nova_quantity') ?? $request->input('nova_number') ?? 0);
        if ($quantity <= 0) {
            return $this->error($request, 'Quantità NOVA non valida', 422);
        }

        $nova = NovaToken::where('game_id', $activePlayer->game_id)->first();
        if (! $nova instanceof NovaToken) {
            return $this->error($request, 'Mercato NOVA non disponibile', 404);
        }

        $sellerActor = $this->resolveActor(
            $activePlayer,
            strtoupper((string) ($request->input('seller_type') ?? 'PLAYER')),
            $request->input('holding_id') ?? $request->input('seller_id'),
        );
        if (! $sellerActor instanceof Player && ! $sellerActor instanceof Holding) {
            return $this->error($request, 'Venditore NOVA non valido', 422);
        }
        if ((int) $sellerActor->nova_tokens < $quantity) {
            return $this->error($request, 'NOVA insufficienti', 422);
        }

        $buyerType = strtoupper((string) ($request->input('buyer_type') ?? $request->input('target_type') ?? 'SYSTEM'));
        $buyerId = (int) ($request->input('buyer_id') ?? $request->input('receiver_id') ?? 0);

        if (in_array($buyerType, ['SYSTEM', 'COMPANY', ''], true)) {
            $price = (float) $nova->price;
            $novaMarketService = app(NovaMarketService::class);
            $total = $novaMarketService->calculateSystemSaleTotal($price, $quantity);

            DB::transaction(function () use ($sellerActor, $nova, $quantity, $total, $novaMarketService, $activePlayer) {
                $sellerActor->decrement('nova_tokens', $quantity);
                $sellerActor->increment('capital', $total);
                $nova->increment('quantity', $quantity);
                $nova->increment('available_quantity', $quantity);

                Transaction::create([
                    'game_id' => $nova->game_id,
                    'turn_number' => $activePlayer->game?->current_turn ?? 1,
                    'seller_type' => $sellerActor->getMorphClass(),
                    'seller_id' => $sellerActor->id,
                    'buyer_type' => null,
                    'buyer_id' => null,
                    'asset_type' => $nova->getMorphClass(),
                    'asset_id' => $nova->id,
                    'price' => round($total / $quantity, 2),
                    'quantity' => $quantity,
                    'is_nova' => true,
                ]);

                $novaMarketService->applySystemTrade($nova, $quantity, false);
            });

            return $this->success($request, "Venduti {$quantity} NOVA al sistema.");
        }

        $buyerActor = $buyerType === 'HOLDING' ? Holding::find($buyerId) : Player::find($buyerId);
        if (! $buyerActor instanceof Player && ! $buyerActor instanceof Holding) {
            return $this->error($request, 'Acquirente NOVA non valido', 422);
        }
        if ($sellerActor->is($buyerActor)) {
            return $this->error($request, 'Non puoi vendere NOVA a te stesso', 422);
        }
        $priceInput = $request->input('price');
        if (! is_numeric($priceInput) || (float) $priceInput <= 0) {
            return $this->error($request, 'Prezzo NOVA non valido', 422);
        }

        $price = (float) $priceInput;
        $total = $price * $quantity;
        if ((float) $buyerActor->capital < $total) {
            return $this->error($request, 'Capitale acquirente insufficiente', 422);
        }

        DB::transaction(function () use ($sellerActor, $buyerActor, $nova, $quantity, $total, $price, $activePlayer) {
            $sellerActor->increment('capital', $total);
            $sellerActor->decrement('nova_tokens', $quantity);
            $buyerActor->decrement('capital', $total);
            $buyerActor->increment('nova_tokens', $quantity);

            Transaction::create([
                'game_id' => $nova->game_id,
                'turn_number' => $activePlayer->game?->current_turn ?? 1,
                'seller_type' => $sellerActor->getMorphClass(),
                'seller_id' => $sellerActor->id,
                'buyer_type' => $buyerActor->getMorphClass(),
                'buyer_id' => $buyerActor->id,
                'asset_type' => $nova->getMorphClass(),
                'asset_id' => $nova->id,
                'price' => $price,
                'quantity' => $quantity,
                'is_nova' => true,
            ]);
        });

        return $this->success($request, "Venduti {$quantity} NOVA a {$buyerActor->name}.");
    }

    private function resolveActor(Player $activePlayer, string $type, mixed $id): Player|Holding|null
    {
        if ($type === 'HOLDING' && is_numeric($id)) {
            $holding = Holding::find((int) $id);
            if (! $holding instanceof Holding) {
                return null;
            }

            $membership = HoldingMember::where('holding_id', $holding->id)
                ->where('player_id', $activePlayer->id)
                ->first();
            if (! $membership) {
                return null;
            }
            $maxPercentage = HoldingMember::where('holding_id', $holding->id)
                ->where('player_id', '!=', $activePlayer->id)
                ->max('own_percentage') ?? 0;
            if ((float) $membership->own_percentage < (float) $maxPercentage) {
                return null;
            }

            return $holding;
        }

        return $activePlayer;
    }

    private function resolveActivePlayer(Request $request): ?Player
    {
        $playerId = $request->hasSession()
            ? $request->session()->get('player_id')
            : null;
        $playerId ??= $request->header('X-Player-Id') ?? $request->query('player_id');

        return is_numeric($playerId) ? Player::find((int) $playerId) : null;
    }

    private function error(Request $request, string $message, int $status): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message, 'error' => $message], $status);
        }

        return back()->with('error', $message);
    }

    private function success(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message], 200);
        }

        return back()->with('success', $message);
    }
}
