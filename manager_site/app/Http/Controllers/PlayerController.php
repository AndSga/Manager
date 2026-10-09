<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PlayerController extends Controller
{
    /**
     * Display the portfolio page for the given player.
     */
    public function show(Request $request, mixed $player_id = null): View|Response
    {
        // 1. Verify that the user is an active registered player
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        // If player_id is not passed, default to active player's id
        if ($player_id === null) {
            $player_id = $activePlayer->id;
        }

        // 2. Validate that player_id is a valid positive integer
        if (! is_numeric($player_id) || (int) $player_id <= 0 || (string) (int) $player_id !== (string) $player_id) {
            return response('Player data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        // 3. Find player or return 404
        $player = Player::find((int) $player_id);

        if (! $player instanceof Player) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // 4. Gather portfolio information
        $movements = $player->getRecentMovements();
        $portfolioShares = $player->getPortfolioShares();

        $ownedCompaniesCollection = $player->getOwnedCompanies();
        /** @var list<array{id: int, name: string, ticker: string, shares_owned: int, own_percentage: string, growth_percentage: string, rent: string, risk: int, inactivity_penalty: string}> $ownedCompaniesData */
        $ownedCompaniesData = [];

        foreach ($ownedCompaniesCollection as $company) {
            $sharesOwned = $company->player_owned_shares;
            if ($sharesOwned <= 0 && ! empty($player->shares_portfolio)) {
                foreach ($player->shares_portfolio as $item) {
                    if ((isset($item['company_id']) && (int) $item['company_id'] === $company->id)
                        || (isset($item['ticker']) && $item['ticker'] === $company->ticker)
                    ) {
                        $sharesOwned = (int) ($item['shares'] ?? 0);
                        break;
                    }
                }
            }
            if ($sharesOwned <= 0) {
                $sharesOwned = $player->shares_count > 0 ? $player->shares_count : 501;
            }

            $ownPct = round(($sharesOwned / 1000) * 100, 1);

            $ownedCompaniesData[] = [
                'id' => $company->id,
                'name' => $company->name,
                'ticker' => $company->ticker,
                'shares_owned' => $sharesOwned,
                'own_percentage' => $ownPct.'%',
                'growth_percentage' => $company->formatted_growth_percentage,
                'rent' => $company->formatted_rent,
                'risk' => $company->risk,
                'inactivity_penalty' => number_format((float) $company->inactivity_penalty, 1, ',', '.').'%',
            ];
        }

        return response()->view('player.portfolio', [
            'player' => $player,
            'movements' => $movements,
            'portfolioShares' => $portfolioShares,
            'ownedCompanies' => $ownedCompaniesData,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Support __invoke or alias.
     */
    public function __invoke(Request $request, mixed $player_id): View|Response
    {
        return $this->show($request, $player_id);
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
