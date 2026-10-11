<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Holding;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class HoldingController extends Controller
{
    /**
     * Display every information and detail of the selected holding.
     */
    public function show(Request $request, mixed $player_id, mixed $holding_id = null): View|Response
    {
        // 1. Fetch the active player
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        // 2. Validate player_id
        if (! is_numeric($player_id) || (int) $player_id <= 0 || (string) (int) $player_id !== (string) $player_id) {
            return response('Holdings data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        // 3. Find player
        $player = Player::find((int) $player_id);

        if (! $player instanceof Player) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // 4. Validate holding_id
        if ($holding_id === null || (is_string($holding_id) && trim($holding_id) === '')) {
            return response('Holdings data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        // If holding_id is numeric, must be > 0
        if (is_numeric($holding_id) && ((int) $holding_id <= 0 || (string) (int) $holding_id !== (string) $holding_id)) {
            return response('Holdings data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        // 5. Find the selected holding
        $holdingModel = null;
        if (is_numeric($holding_id)) {
            $holdingModel = Holding::find((int) $holding_id);
        }
        if (! $holdingModel && is_string($holding_id)) {
            $holdingModel = Holding::where('name', $holding_id)->first();
        }

        if (! $holdingModel instanceof Holding) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // 6. Partners
        $partnersList = $holdingModel->members->pluck('name')->all();
        $partnersFormatted = ! empty($partnersList) ? implode(', ', $partnersList) : 'N/A';

        // 7. Shares owned table
        $sharesOwnedRecords = $holdingModel->companyShares()->with('company')->get();
        /** @var list<array{company_id: int, company_name: string, ticker: string, shares: int, share_value: string, growth_percentage: string}> $sharesOwned */
        $sharesOwned = [];
        $totalShares = 0;

        foreach ($sharesOwnedRecords as $shareRecord) {
            $company = $shareRecord->company;
            if ($company instanceof Company) {
                $totalShares += $shareRecord->quantity;
                $sharesOwned[] = [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'ticker' => $company->ticker,
                    'shares' => $shareRecord->quantity,
                    'share_value' => '€'.number_format((float) $company->shares_value, 0, ',', '.'),
                    'growth_percentage' => '+0,0%',
                ];
            }
        }

        // Prepare unified holding representation
        $holdingData = [
            'id' => $holdingModel->id,
            'name' => $holdingModel->name,
            'capital' => $holdingModel->capital,
            'formatted_capital' => '€'.number_format((float) $holdingModel->capital, 0, ',', '.'),
            'partners_name' => $partnersFormatted,
            'total_shares' => $totalShares,
            'total_nova_tokens' => $holdingModel->nova_tokens,
        ];

        // 8. Movements: last movements of the holding
        /** @var list<array{type: string, description: string, amount?: int|float, date?: string}> $movements */
        $movements = [];
        foreach ($sharesOwned as $shareItem) {
            $movements[] = [
                'type' => 'BUY',
                'description' => "Acquisto {$shareItem['shares']} quote {$shareItem['company_name']}",
                'amount' => 0,
                'date' => date('Y-m-d'),
            ];
        }

        // 9. Extract owned companies
        $ownedCompanies = [];
        foreach ($holdingModel->ownedCompanies as $company) {
            $ownedCompanies[] = [
                'id' => $company->id,
                'name' => $company->name,
                'ticker' => $company->ticker,
                'own_percentage' => '100,0%',
                'growth_percentage' => '+0,0%',
                'rent' => '€'.number_format((float) $company->rent, 0, ',', '.'),
                'risk' => $company->risk,
                'inactive_penalty' => number_format((float) $company->inactive_penalty, 1, ',', '.').'%',
            ];
        }

        return response()->view('holdings.show', [
            'player' => $player,
            'holding' => $holdingData,
            'movements' => $movements,
            'shares_owned' => $sharesOwned,
            'owned_companies' => $ownedCompanies,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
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
