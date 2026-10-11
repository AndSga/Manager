<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BuySharesController extends Controller
{
    /**
     * Handle buying shares from the system.
     */
    public function __invoke(Request $request, mixed $player_id = null): RedirectResponse|JsonResponse|Response
    {
        return $this->buy($request, $player_id);
    }

    /**
     * Process purchasing shares for the active player.
     */
    public function buy(Request $request, mixed $player_id = null): RedirectResponse|JsonResponse|Response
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

        // 3. Find player or 404
        $player = Player::find((int) $player_id);

        if (! $player instanceof Player) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // 4. Validate input
        $companyId = $request->input('company_id');
        $shares = (int) $request->input('shares', 0);

        if (! is_numeric($companyId) || (int) $companyId <= 0 || $shares <= 0) {
            return response('Dati operazione non validi', 400, [
                'Location' => "/api/v1/{$player->id}/SharesMovement",
            ]);
        }

        $company = Company::find((int) $companyId);
        if (! $company instanceof Company) {
            return response('Azienda non trovata', 404, [
                'Location' => "/api/v1/{$player->id}/SharesMovement",
            ]);
        }

        $totalCost = $shares * (float) $company->shares_value;

        if ((float) $player->capital < $totalCost) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Capitale insufficiente per completare l\'acquisto'], 422);
            }

            return redirect()->to("/api/v1/{$player->id}/SharesMovement")->with('error', 'Capitale insufficiente');
        }

        // 5. Execute transaction
        $player->capital = (float) $player->capital - $totalCost;
        $player->save();

        /** @var CompanyShare $shareRecord */
        $shareRecord = CompanyShare::firstOrNew([
            'player_id' => $player->id,
            'company_id' => $company->id,
            'holder_type' => 'PLAYER',
        ]);

        $shareRecord->quantity = (int) $shareRecord->quantity + $shares;
        $shareRecord->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Acquistate {$shares} azioni di {$company->name}",
                'capital' => $player->capital,
                'shares' => $shareRecord->quantity,
            ]);
        }

        return redirect()->to("/api/v1/{$player->id}/SharesMovement")->with('success', "Acquistate {$shares} azioni di {$company->name}");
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
