<?php

namespace App\Http\Controllers;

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

        // Also check if holding is in player's JSON/helper details
        $holdingDetails = null;
        /** @var array<string, mixed>|null $rawHoldingItem */
        $rawHoldingItem = null;
        $playerHoldings = $player->getHoldingsDetails();
        foreach ($playerHoldings as $ph) {
            if ((string) $ph['id'] === (string) $holding_id || (string) $ph['name'] === (string) $holding_id) {
                $holdingDetails = $ph;
                break;
            }
        }

        $rawHoldings = $player->getAttribute('holdings');
        if (is_iterable($rawHoldings)) {
            foreach ($rawHoldings as $item) {
                if (is_array($item)) {
                    if ((isset($item['id']) && (string) $item['id'] === (string) $holding_id) || (isset($item['name']) && (string) $item['name'] === (string) $holding_id)) {
                        $rawHoldingItem = $item;
                        break;
                    }
                }
            }
        }

        if (! $holdingModel && ! $holdingDetails) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // Prepare unified holding representation
        $holdingData = [
            'id' => $holdingModel ? $holdingModel->id : $holdingDetails['id'],
            'name' => $holdingModel ? $holdingModel->name : $holdingDetails['name'],
            'capital' => $holdingModel ? $holdingModel->capital : $holdingDetails['capital'],
            'formatted_capital' => $holdingModel ? $holdingModel->formatted_capital : $holdingDetails['formatted_capital'],
            'partners_name' => $holdingModel ? $holdingModel->partners_formatted : $holdingDetails['partners_name'],
            'total_shares' => $holdingModel ? $holdingModel->total_shares : $holdingDetails['total_shares'],
            'total_nova_tokens' => $holdingModel ? $holdingModel->total_nova_tokens : $holdingDetails['total_nova_tokens'],
        ];

        // Extract movements (last 10)
        $movements = $holdingModel ? $holdingModel->getRecentMovements() : [];
        if (empty($movements) && $rawHoldingItem !== null && ! empty($rawHoldingItem['movements']) && is_array($rawHoldingItem['movements'])) {
            $movements = array_slice(array_values($rawHoldingItem['movements']), -10);
        }

        // Extract shares owned table
        $sharesOwned = $holdingModel ? $holdingModel->getPortfolioShares() : [];
        if (empty($sharesOwned) && $rawHoldingItem !== null && ! empty($rawHoldingItem['companies']) && is_array($rawHoldingItem['companies'])) {
            /** @var list<array{company_id: int, company_name: string, ticker: string, shares: int, share_value: string, growth_percentage: string}> $rawCompanies */
            $rawCompanies = $rawHoldingItem['companies'];
            $sharesOwned = $rawCompanies;
        }

        // Extract owned companies (>500 shares or owner)
        $ownedCompanies = [];
        if ($holdingModel) {
            foreach ($holdingModel->getOwnedCompanies() as $company) {
                $ownedCompanies[] = [
                    'id' => $company->id,
                    'name' => $company->name,
                    'ticker' => $company->ticker,
                    'own_percentage' => '100,0%',
                    'growth_percentage' => $company->formatted_growth_percentage,
                    'rent' => $company->formatted_rent,
                    'risk' => $company->risk,
                    'inactive_penalty' => number_format($company->inactive_penalty, 1, ',', '.').'%',
                ];
            }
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
