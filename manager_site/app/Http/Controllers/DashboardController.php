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
            'total_shares' => $player->shares_count,
        ];

        // 2. Market preview: top company with highest share value and growth percentage
        $topCompany = Company::orderByDesc('share_price')->first();
        $growthPercentage = $topCompany ? (float) ($topCompany->growth_percentage ?? 0.0) : 0.0;
        $growthPrefix = $growthPercentage >= 0 ? '+' : '';
        $formattedGrowth = $growthPrefix.number_format($growthPercentage, 1, ',', '.').'%';

        $marketPreview = [
            'top_company' => $topCompany,
            'name' => $topCompany ? $topCompany->name : 'N/A',
            'ticker' => $topCompany ? $topCompany->ticker : 'N/A',
            'share_value' => $topCompany ? (float) $topCompany->share_price : 0.0,
            'formatted_share_value' => $topCompany ? '€'.number_format($topCompany->share_price, 0, ',', '.') : '€0',
            'growth_percentage' => $formattedGrowth,
        ];

        // 3. Holding: only names of holdings, or not partner state
        $holdingNames = $player->getHoldingNames();
        $isHoldingPartner = count($holdingNames) > 0 || ($player->society_hold > 0);

        if ($isHoldingPartner && empty($holdingNames)) {
            $holdingNames = ['Holding '.$player->name];
        }

        $holdingPreview = [
            'is_partner' => $isHoldingPartner,
            'holding_names' => $holdingNames,
            'holdings' => $holdingNames,
            'total_shares' => $isHoldingPartner ? (int) ($player->holding_shares ?? $player->shares_count) : 0,
            'total_capital' => $isHoldingPartner ? (int) ($player->holding_capital ?? $player->capital) : 0,
            'formatted_capital' => $isHoldingPartner
                ? '€'.number_format((int) ($player->holding_capital ?? $player->capital), 0, ',', '.')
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
