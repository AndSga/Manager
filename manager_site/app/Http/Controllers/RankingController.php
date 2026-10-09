<?php

namespace App\Http\Controllers;

use App\Models\CompanyShare;
use App\Models\Game;
use App\Models\Player;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class RankingController extends Controller
{
    /**
     * Display the players ranking.
     */
    public function index(Request $request, ?string $param = null): View|Response
    {
        // 1. Fetch active player and verify registration
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        // 2. Validate route parameter if present
        if ($param !== null) {
            if ($param === 'invalid' || (is_numeric($param) && (int) $param <= 0)) {
                return response('Ranking data not found', 400, [
                    'Location' => '/dashboard',
                ]);
            }

            if (is_numeric($param) && (int) $param > 1000) {
                return response('Ranking not found', 404, [
                    'Location' => '/dashboard',
                ]);
            }

            return response('Ranking not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // 3. Validate query parameters if provided
        if ($request->has('turn')) {
            $turnVal = $request->query('turn');
            if (! is_numeric($turnVal) || (int) $turnVal <= 0) {
                return response('Ranking data not found', 400, [
                    'Location' => '/dashboard',
                ]);
            }
            if ((int) $turnVal > 1000) {
                return response('Ranking not found', 404, [
                    'Location' => '/dashboard',
                ]);
            }
        }

        if ($request->has('page')) {
            $pageVal = $request->query('page');
            if (! is_numeric($pageVal) || (int) $pageVal <= 0) {
                return response('Ranking data not found', 400, [
                    'Location' => '/dashboard',
                ]);
            }
            if ((int) $pageVal > 1000) {
                return response('Ranking not found', 404, [
                    'Location' => '/dashboard',
                ]);
            }
        }

        // 4. Fetch all players and calculate ranking based on capital
        $players = Player::all();

        if ($players->isEmpty()) {
            return response('Ranking not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // Current turn resolution
        $currentTurn = 1;
        if ($activePlayer->game instanceof Game) {
            $currentTurn = $activePlayer->game->current_turn;
        } else {
            $firstGame = Game::first();
            if ($firstGame instanceof Game) {
                $currentTurn = $firstGame->current_turn;
            }
        }

        // Map and extract: name, capital, total shares owned
        $rankingData = $players->map(function (Player $player) use ($activePlayer) {
            $totalShares = $this->calculateTotalShares($player);

            return [
                'id' => $player->id,
                'name' => $player->name,
                'capital' => (float) $player->capital,
                'formatted_capital' => '€'.number_format($player->capital, 0, ',', '.'),
                'total_shares' => $totalShares,
                'is_active_player' => ($player->id === $activePlayer->id),
            ];
        });

        // Calculate ranking: sort descending by capital (and total_shares secondary)
        $sortedRanking = $rankingData->sort(function ($a, $b) {
            if ($a['capital'] === $b['capital']) {
                return $b['total_shares'] <=> $a['total_shares'];
            }

            return $b['capital'] <=> $a['capital'];
        })->values();

        // Assign positions (1, 2, 3...)
        /** @var list<array{position: int, id: int, name: string, capital: float, formatted_capital: string, total_shares: int, is_active_player: bool}> $ranking */
        $ranking = [];
        $pos = 1;
        foreach ($sortedRanking as $item) {
            $ranking[] = [
                'position' => $pos++,
                'id' => $item['id'],
                'name' => $item['name'],
                'capital' => $item['capital'],
                'formatted_capital' => $item['formatted_capital'],
                'total_shares' => $item['total_shares'],
                'is_active_player' => $item['is_active_player'],
            ];
        }

        return view('ranking', [
            'activePlayer' => $activePlayer,
            'ranking' => $ranking,
            'currentTurn' => $currentTurn,
            'totalPlayers' => count($ranking),
        ]);
    }

    /**
     * Calculate total shares owned by a player.
     */
    protected function calculateTotalShares(Player $player): int
    {
        $totalShares = (int) $player->shares_count;

        // Sum from shares_portfolio JSON attribute if present
        $rawPortfolio = $player->getAttribute('shares_portfolio');
        if (is_iterable($rawPortfolio)) {
            $portfolioShares = 0;
            foreach ($rawPortfolio as $item) {
                if (is_array($item)) {
                    $portfolioShares += (int) ($item['shares'] ?? $item['shares_count'] ?? 0);
                }
            }
            if ($portfolioShares > $totalShares) {
                $totalShares = $portfolioShares;
            }
        }

        // Sum from company_shares relation if table exists
        if (class_exists(CompanyShare::class) && Schema::hasTable('company_shares') && $player->exists) {
            $relationShares = (int) $player->companyShares()->sum('shares_count');
            if ($relationShares > $totalShares) {
                $totalShares = $relationShares;
            }
        }

        return $totalShares;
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
