<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Player;
use App\Models\Transaction;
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

        // 3. Verify that the company page exists and belongs to the current game
        $companyRecord = $this->findCompanyForGame(
            $this->currentGameId($request, $player),
            $company
        );

        if (! $companyRecord instanceof Company) {
            return response('Page not found', 404, [
                'Location' => '/CompaniesDashboard',
            ]);
        }

        // 4. Prepare data for the cards strictly from database
        // Retrieve last 5 movements from transactions where seller_type is null (sales by system) or buyer_type is null (purchasings by system)
        $transactions = Transaction::where('is_nova', false)
            ->where('asset_type', $companyRecord->getMorphClass())
            ->where('asset_id', $companyRecord->id)
            ->where(function ($query) {
                $query->whereNull('seller_type')
                    ->orWhereNull('buyer_type');
            })
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $shareMovements = [];
        foreach ($transactions as $tx) {
            if (is_null($tx->seller_type)) {
                $shareMovements[] = [
                    'type' => 'system_sell',
                    'description' => 'Sistema vende quote sul mercato',
                    'shares' => (int) $tx->quantity,
                ];
            } elseif (is_null($tx->buyer_type)) {
                $shareMovements[] = [
                    'type' => 'system_gain',
                    'description' => 'Sistema acquista quote da riscatto',
                    'shares' => (int) $tx->quantity,
                ];
            }
        }

        // Fetch last 5 growth percentages picked strictly from table company_growth_history
        $growthHistories = $companyRecord->growthHistories()
            ->orderByDesc('turn_number')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return response()->view('companies.show', [
            'player' => $player,
            'company' => $companyRecord,
            'shareMovements' => $shareMovements,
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
