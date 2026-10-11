<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SellSharesController extends Controller
{
    /**
     * Handle selling shares to system or another player.
     */
    public function __invoke(Request $request, mixed $player_id = null): RedirectResponse|JsonResponse|Response
    {
        return $this->sell($request, $player_id);
    }

    /**
     * Process selling shares for the active player.
     */
    public function sell(Request $request, mixed $player_id = null): RedirectResponse|JsonResponse|Response
    {
        // 1. Authenticate active player
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        if ($player_id === null) {
            $player_id = $activePlayer->id;
        }

        // 2. Validate player_id
        if (! is_numeric($player_id) || (int) $player_id <= 0 || (string) (int) $player_id !== (string) $player_id) {
            return response('Shares movement data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        // 3. Find seller player or 404
        $seller = Player::find((int) $player_id);

        if (! $seller instanceof Player) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // 4. Validate input
        $companyId = $request->input('company_id') ?? $request->input('sell_company_id');
        $shares = (int) ($request->input('shares') ?? $request->input('sell_shares', 0));
        $buyerTarget = $request->input('buyer') ?? $request->input('target', 'system');

        if (! is_numeric($companyId) || (int) $companyId <= 0 || $shares <= 0) {
            return response('Dati operazione non validi', 400, [
                'Location' => "/api/v1/{$seller->id}/SharesMovement",
            ]);
        }

        $company = Company::find((int) $companyId);
        if (! $company instanceof Company) {
            return response('Azienda non trovata', 404, [
                'Location' => "/api/v1/{$seller->id}/SharesMovement",
            ]);
        }

        // Check seller has enough shares
        $sellerShare = CompanyShare::where('player_id', $seller->id)
            ->where('company_id', $company->id)
            ->where('holder_type', 'PLAYER')
            ->first();

        if (! $sellerShare || $sellerShare->quantity < $shares) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Azioni insufficienti da vendere'], 422);
            }

            return redirect()->to("/api/v1/{$seller->id}/SharesMovement")->with('error', 'Azioni insufficienti');
        }

        $isSystem = ($buyerTarget === 'system' || $buyerTarget === null || $buyerTarget === '');

        if ($isSystem) {
            // Price is actual market price
            $pricePerShare = (float) $company->shares_value;
            $totalProceeds = $shares * $pricePerShare;

            $seller->capital = (float) $seller->capital + $totalProceeds;
            $seller->save();

            $sellerShare->quantity = $sellerShare->quantity - $shares;
            $sellerShare->save();
        } else {
            // Target is a player
            $buyerId = (int) $buyerTarget;
            $buyer = Player::find($buyerId);

            if (! $buyer instanceof Player || $buyer->id === $seller->id) {
                return response('Acquirente non valido', 400, [
                    'Location' => "/api/v1/{$seller->id}/SharesMovement",
                ]);
            }

            $priceInput = $request->input('price') ?? $request->input('sell_price');
            $pricePerShare = is_numeric($priceInput) && (float) $priceInput > 0
                ? (float) $priceInput
                : (float) $company->shares_value;

            $totalProceeds = $shares * $pricePerShare;

            if ((float) $buyer->capital < $totalProceeds) {
                if ($request->wantsJson()) {
                    return response()->json(['error' => 'L\'acquirente non ha capitale sufficiente'], 422);
                }

                return redirect()->to("/api/v1/{$seller->id}/SharesMovement")->with('error', 'L\'acquirente non ha capitale sufficiente');
            }

            // Transfer capital
            $buyer->capital = (float) $buyer->capital - $totalProceeds;
            $buyer->save();

            $seller->capital = (float) $seller->capital + $totalProceeds;
            $seller->save();

            // Transfer shares
            $sellerShare->quantity = $sellerShare->quantity - $shares;
            $sellerShare->save();

            /** @var CompanyShare $buyerShare */
            $buyerShare = CompanyShare::firstOrNew([
                'player_id' => $buyer->id,
                'company_id' => $company->id,
                'holder_type' => 'PLAYER',
            ]);
            $buyerShare->quantity = (int) $buyerShare->quantity + $shares;
            $buyerShare->save();
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Vendute {$shares} azioni di {$company->name}",
                'capital' => $seller->capital,
                'remaining_shares' => $sellerShare->quantity,
            ]);
        }

        return redirect()->to("/api/v1/{$seller->id}/SharesMovement")->with('success', "Vendute {$shares} azioni di {$company->name}");
    }

    /**
     * Resolve the active authenticated player from session or headers/query.
     */
    private function resolveActivePlayer(Request $request): ?Player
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
