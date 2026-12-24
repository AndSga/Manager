<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the player dashboard.
     */
    public function index(Request $request): View|Response
    {
        $player = null;

        if ($request->hasSession()) {
            $playerId = $request->session()->get('player_id');
            if ($playerId) {
                $player = Player::find($playerId);
            }
        }

        if (! $player) {
            $playerId = $request->header('X-Player-Id') ?? $request->query('player_id');
            if ($playerId) {
                $player = Player::find($playerId);
            }
        }

        if (! $player instanceof Player) {
            return response('Giocatore non autenticato o non selezionato', 401, [
                'Location' => '/',
            ]);
        }

        // 1. Player summary: capital remaining, total shares owned
        $playerSummary = [
            'capital' => $player->capital,
            'formatted_capital' => '€'.number_format($player->capital, 0, ',', '.'),
            'total_shares' => (int) $player->companyShares()->sum('quantity'),
        ];

        // 2. Market preview: top company with highest share value and growth percentage
        $topCompany = Company::query()
            ->forGame($this->currentGameId($request, $player))
            ->withSum('growthHistories as cumulative_growth_percentage', 'growth_percentage')
            ->orderByDesc('shares_value')
            ->first();
        $cumulativeGrowth = (float) ($topCompany?->cumulative_growth_percentage ?? 0);
        $formattedGrowth = ($cumulativeGrowth >= 0 ? '+' : '')
            .number_format($cumulativeGrowth, 1, ',', '.').'%';

        $marketPreview = [
            'top_company' => $topCompany,
            'name' => $topCompany ? $topCompany->name : 'N/A',
            'ticker' => $topCompany ? $topCompany->ticker : 'N/A',
            'share_value' => $topCompany ? (float) $topCompany->shares_value : 0.0,
            'formatted_share_value' => $topCompany ? '€'.number_format($topCompany->shares_value, 0, ',', '.') : '€0',
            'growth_percentage' => $formattedGrowth,
        ];

        // 3. Holding: only names of holdings, or not partner state
        $holdingCollection = $player->holdings()->with('companyShares')->get();
        $holdingNames = $holdingCollection->pluck('name')->all();
        $isHoldingPartner = count($holdingNames) > 0;

        $totalHoldingShares = (int) $holdingCollection->sum(fn ($h) => $h->companyShares->sum('quantity'));
        $totalHoldingCapital = (float) $holdingCollection->sum('capital');

        $holdingPreview = [
            'is_partner' => $isHoldingPartner,
            'holding_names' => $holdingNames,
            'holdings' => $holdingNames,
            'total_shares' => $totalHoldingShares,
            'total_capital' => (int) $totalHoldingCapital,
            'formatted_capital' => $isHoldingPartner
                ? '€'.number_format($totalHoldingCapital, 0, ',', '.')
                : '€0',
        ];

        // 4. News: string saying "Latest News"
        $newsPreview = 'Latest News';

        // 5. Ranking: position of the player in ranking as "Position - number"
        $position = Player::where('capital', '>', $player->capital)->count() + 1;
        $rankingPreview = "Position - {$position}";

        return response()->view('dashboard', [
            'player' => $player,
            'playerSummary' => $playerSummary,
            'marketPreview' => $marketPreview,
            'holdingPreview' => $holdingPreview,
            'newsPreview' => $newsPreview,
            'rankingPreview' => $rankingPreview,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Handle invokable controller call.
     */
    public function __invoke(Request $request): View|Response
    {
        return $this->index($request);
    }
}
