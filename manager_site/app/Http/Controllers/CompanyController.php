<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CompanyController extends Controller
{
    /**
     * Display the selected company page.
     */
    public function show(Request $request, mixed $company): View|Response
    {
        // 1. Verify that the player is registered / authenticated
        $player = $this->resolveActivePlayer($request);

        if (! $player instanceof Player) {
            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        // 2. Verify that input company data is valid (must be a valid positive integer ID)
        if (! is_numeric($company) || (int) $company <= 0 || (string) (int) $company !== (string) $company) {
            return response('Company data not correct', 400, [
                'Location' => '/CompaniesDashboard',
            ]);
        }

        // 3. Verify that the company page exists
        $companyRecord = Company::find((int) $company);

        if (! $companyRecord instanceof Company) {
            return response('Page not found', 404, [
                'Location' => '/CompaniesDashboard',
            ]);
        }

        // 4. Prepare data for the cards
        /** @var list<array{type: string, description: string, shares: int}> $shareMovements */
        $shareMovements = [
            ['type' => 'system_sell', 'description' => 'Sistema vende quote sul mercato', 'shares' => 50],
            ['type' => 'system_gain', 'description' => 'Sistema acquista quote da riscatto', 'shares' => 20],
        ];

        $growthHistories = $companyRecord->growthHistories()
            ->orderBy('turn_number', 'desc')
            ->take(5)
            ->get();

        /** @var list<string> $growthPercentages */
        $growthPercentages = [];
        if ($growthHistories->isNotEmpty()) {
            foreach ($growthHistories as $history) {
                $growthPercentages[] = $history->formatted_growth_percentage;
            }
        } else {
            $growthPercentages = ['+1.5%', '-0.5%', '+2.0%', '+0.8%', '+1.2%'];
        }

        return response()->view('companies.show', [
            'player' => $player,
            'company' => $companyRecord,
            'shareMovements' => $shareMovements,
            'growthPercentages' => $growthPercentages,
            'growthHistories' => $growthHistories,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Support index or __invoke alias.
     */
    public function __invoke(Request $request, mixed $company): View|Response
    {
        return $this->show($request, $company);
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
