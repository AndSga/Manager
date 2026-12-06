<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Player;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Resolve the identifier of the game that is currently being played.
     *
     * The player's assigned game has priority, then the session game, then an
     * explicit game id sent by the client. Returns null when no game context is
     * available (e.g. legacy data or isolated unit tests).
     */
    protected function currentGameId(Request $request, ?Player $player = null): ?int
    {
        if ($player instanceof Player && $player->game_id) {
            return (int) $player->game_id;
        }

        if ($request->hasSession()) {
            $sessionGameId = $request->session()->get('game_id');
            if ($sessionGameId) {
                return (int) $sessionGameId;
            }
        }

        $requestGameId = $request->header('X-Game-Id') ?? $request->query('game_id');

        return is_numeric($requestGameId) ? (int) $requestGameId : null;
    }

    /**
     * Find a company by id while enforcing the game boundary when both the
     * company and the current context expose a game id.
     *
     * Legacy companies with a null game_id remain accessible so that older
     * data and tests keep working.
     */
    protected function findCompanyForGame(?int $gameId, mixed $companyId): ?Company
    {
        if (! is_numeric($companyId)) {
            return null;
        }

        $company = Company::find((int) $companyId);

        if (! $company instanceof Company) {
            return null;
        }

        if ($gameId !== null && $company->game_id !== null && (int) $company->game_id !== $gameId) {
            return null;
        }

        return $company;
    }
}
