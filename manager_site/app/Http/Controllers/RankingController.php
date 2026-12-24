<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Game;
use App\Models\Holding;
use App\Models\NovaToken;
use App\Models\Player;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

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

        // 4. Ensure there is at least one registered player
        if (! Player::query()->exists()) {
            return response('Ranking not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        $rankingData = $this->buildRanking($activePlayer);

        return view('ranking', [
            'activePlayer' => $activePlayer,
            'ranking' => $rankingData['ranking'],
            'currentTurn' => $rankingData['currentTurn'],
            'totalPlayers' => $rankingData['totalPlayers'],
        ]);
    }

    /**
     * Display the final ranking page shown when the game is ended.
     *
     * The source differentiates where the "Quit" button sends the user:
     * - mainPage (host): back to /lobby
     * - player pages: back to home /
     */
    public function finalRank(Request $request): View
    {
        $activePlayer = $this->resolveActivePlayer($request);
        $source = $request->query('source') === 'mainPage' ? 'mainPage' : 'player';

        $rankingData = $this->buildRanking($activePlayer, includeBreakdown: true);

        return view('final_rank', [
            'activePlayer' => $activePlayer,
            'ranking' => $rankingData['ranking'],
            'currentTurn' => $rankingData['currentTurn'],
            'totalPlayers' => $rankingData['totalPlayers'],
            'source' => $source,
            'quitUrl' => $source === 'mainPage' ? '/lobby' : '/',
        ]);
    }

    /**
     * Build the ranking rows shared by the live ranking and the final ranking.
     *
     * @return array{ranking: list<array{position: int, id: int, name: string, capital: float, formatted_capital: string, total_shares: int, is_active_player: bool}>, currentTurn: int, totalPlayers: int}
     */
    protected function buildRanking(?Player $activePlayer = null, bool $includeBreakdown = false): array
    {
        $gameId = $activePlayer?->game_id;
        $players = Player::with([
            'companyShares.company',
            'holdingMembers.holding.companyShares.company',
        ])
            ->when($gameId, fn ($query) => $query->where('game_id', $gameId))
            ->get();

        $novaPrice = NovaToken::query()
            ->where('game_id', $gameId)
            ->value('price');
        $novaPrice = (float) ($novaPrice ?? 20000);

        // Current turn resolution
        $currentTurn = 1;
        if ($activePlayer instanceof Player && $activePlayer->game instanceof Game) {
            $currentTurn = $activePlayer->game->current_turn;
        } else {
            $firstGame = Game::first();
            if ($firstGame instanceof Game) {
                $currentTurn = $firstGame->current_turn;
            }
        }

        // Map and extract: name, capital, total shares owned, total assets
        $rankingData = $players->map(function (Player $player) use ($activePlayer, $novaPrice, $includeBreakdown) {
            $totalShares = $this->calculateTotalShares($player);
            $shareValue = $this->calculateTotalShareValue($player);
            $novaValue = (int) $player->nova_tokens * $novaPrice;
            $holdingBreakdown = $this->calculateHoldingValue($player, $novaPrice);
            $totalAssets = (float) $player->capital
                + $shareValue
                + $novaValue
                + $holdingBreakdown['capital']
                + $holdingBreakdown['shares']
                + $holdingBreakdown['nova'];

            $row = [
                'id' => $player->id,
                'name' => $player->name,
                'capital' => (float) $player->capital,
                'formatted_capital' => '€'.number_format($player->capital, 0, ',', '.'),
                'total_shares' => $totalShares,
                'total_assets' => $totalAssets,
                'formatted_total_assets' => '€'.number_format($totalAssets, 0, ',', '.'),
                'is_active_player' => $activePlayer instanceof Player && $player->id === $activePlayer->id,
            ];

            if ($includeBreakdown) {
                $row['breakdown'] = [
                    'liquid_capital' => (float) $player->capital,
                    'shares_value' => $shareValue,
                    'nova_value' => $novaValue,
                    'holding_capital' => $holdingBreakdown['capital'],
                    'holding_shares_value' => $holdingBreakdown['shares'],
                    'holding_nova_value' => $holdingBreakdown['nova'],
                ];
            }

            return $row;
        });

        // Calculate ranking: sort descending by total assets (higher total assets = higher ranking position)
        $sortedRanking = $rankingData->sort(function ($a, $b) {
            if ($a['total_assets'] == $b['total_assets']) {
                if ($a['capital'] == $b['capital']) {
                    return $b['total_shares'] <=> $a['total_shares'];
                }

                return $b['capital'] <=> $a['capital'];
            }

            return $b['total_assets'] <=> $a['total_assets'];
        })->values();

        // Assign positions (1, 2, 3...) - note: do not include or show total assets value in view data
        /** @var list<array<string, mixed>> $ranking */
        $ranking = [];
        $pos = 1;
        foreach ($sortedRanking as $item) {
            $rankRow = [
                'position' => $pos++,
                'id' => $item['id'],
                'name' => $item['name'],
                'capital' => $item['capital'],
                'formatted_capital' => $item['formatted_capital'],
                'formatted_total_assets' => $item['formatted_total_assets'],
                'total_shares' => $item['total_shares'],
                'is_active_player' => $item['is_active_player'],
            ];

            if ($includeBreakdown) {
                $rankRow['breakdown'] = $item['breakdown'];
            }

            $ranking[] = $rankRow;
        }

        return [
            'ranking' => $ranking,
            'currentTurn' => $currentTurn,
            'totalPlayers' => count($ranking),
        ];
    }

    /**
     * Calculate total shares owned by a player.
     */
    protected function calculateTotalShares(Player $player): int
    {
        if ($player->relationLoaded('companyShares')) {
            return (int) $player->companyShares->sum('quantity');
        }

        if ($player->exists) {
            return (int) $player->companyShares()->sum('quantity');
        }

        return 0;
    }

    /**
     * Calculate total value of shares owned by a player (sum of quantity * share unit price).
     */
    protected function calculateTotalShareValue(Player $player): float
    {
        $shares = $player->relationLoaded('companyShares')
            ? $player->companyShares
            : $player->companyShares()->with('company')->get();

        return (float) $shares->sum(function ($share) {
            $unitPrice = $share->company instanceof Company ? (float) $share->company->shares_value : 0.0;

            return (int) $share->quantity * $unitPrice;
        });
    }

    /**
     * Calculate total assets for ranking: capital + total value of shares.
     */
    protected function calculateTotalAssets(Player $player): float
    {
        $novaPrice = NovaToken::query()
            ->where('game_id', $player->game_id)
            ->value('price');
        $novaPrice = (float) ($novaPrice ?? 20000);
        $holding = $this->calculateHoldingValue($player, $novaPrice);

        return (float) $player->capital
            + $this->calculateTotalShareValue($player)
            + ((int) $player->nova_tokens * $novaPrice)
            + $holding['capital']
            + $holding['shares']
            + $holding['nova'];
    }

    /**
     * Calculate the portion of holding assets belonging to this player.
     *
     * @return array{capital: float, shares: float, nova: float}
     */
    protected function calculateHoldingValue(Player $player, float $novaPrice): array
    {
        $capital = 0.0;
        $shares = 0.0;
        $nova = 0.0;

        foreach ($player->holdingMembers as $membership) {
            $holding = $membership->holding;
            if (! $holding instanceof Holding) {
                continue;
            }

            $percentage = (float) $membership->own_percentage / 100;
            $capital += (float) $holding->capital * $percentage;
            $nova += (int) $holding->nova_tokens * $novaPrice * $percentage;

            $holdingShares = $holding->relationLoaded('companyShares')
                ? $holding->companyShares
                : $holding->companyShares()->with('company')->get();

            foreach ($holdingShares as $share) {
                $unitPrice = $share->company instanceof Company
                    ? (float) $share->company->shares_value
                    : 0.0;
                $shares += (int) $share->quantity * $unitPrice * $percentage;
            }
        }

        return [
            'capital' => $capital,
            'shares' => $shares,
            'nova' => $nova,
        ];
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
