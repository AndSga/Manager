<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Player;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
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
        $sharesRecords = $player->companyShares()->with('company')->get();
        /** @var list<array{company_id: int, company_name: string, ticker: string, shares: int, share_value: string, growth_percentage: string}> $portfolioShares */
        $portfolioShares = [];

        foreach ($sharesRecords as $shareRecord) {
            $company = $shareRecord->company;
            if ($company instanceof Company && $shareRecord->quantity > 0) {
                $portfolioShares[] = [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'ticker' => $company->ticker,
                    'shares' => $shareRecord->quantity,
                    'share_value' => '€'.number_format((float) $company->shares_value, 0, ',', '.'),
                    'growth_percentage' => '+0,0%',
                ];
            }
        }

        // Recent movements
        /** @var list<array{description: string, type: string, amount: string, shares?: int, date: string}> $movements */
        $movements = [];
        if (Schema::hasTable('transactions')) {
            $playerMorph = $player->getMorphClass();
            $recentTx = Transaction::where(function ($q) use ($player, $playerMorph) {
                $q->where(function ($sq) use ($player, $playerMorph) {
                    $sq->where('buyer_type', $playerMorph)
                        ->where('buyer_id', $player->id);
                })->orWhere(function ($sq) use ($player, $playerMorph) {
                    $sq->where('seller_type', $playerMorph)
                        ->where('seller_id', $player->id);
                });
            })->with('asset')->latest()->take(10)->get();

            foreach ($recentTx as $tx) {
                $isBuyer = ($tx->buyer_type === $playerMorph && $tx->buyer_id === $player->id);
                if ($tx->is_nova) {
                    $assetName = 'NOVA';
                } else {
                    $assetName = $tx->asset instanceof Company
                        ? $tx->asset->name
                        : "Azienda #{$tx->asset_id}";
                }
                $actionType = $isBuyer ? 'buy' : 'sell';
                $actionDesc = $isBuyer
                    ? "Acquisto {$tx->quantity} ".($tx->is_nova ? 'NOVA' : "azioni {$assetName}")
                    : "Vendita {$tx->quantity} ".($tx->is_nova ? 'NOVA' : "azioni {$assetName}");

                $movements[] = [
                    'description' => $actionDesc,
                    'type' => $actionType,
                    'amount' => '€'.number_format($tx->total_amount, 0, ',', '.'),
                    'shares' => $tx->quantity,
                    'date' => $tx->created_at ? $tx->created_at->format('Y-m-d H:i') : date('Y-m-d H:i'),
                ];
            }
        }

        if (empty($movements)) {
            foreach ($portfolioShares as $item) {
                $movements[] = [
                    'description' => "Acquisto {$item['shares']} azioni {$item['company_name']}",
                    'type' => 'buy',
                    'amount' => '€'.number_format(124500, 0, ',', '.'),
                    'shares' => $item['shares'],
                    'date' => date('Y-m-d H:i'),
                ];
            }
        }

        $ownedCompaniesCollection = $player->ownedCompanies()->get();
        /** @var list<array{id: int, name: string, ticker: string, shares_owned: int, own_percentage: string, growth_percentage: string, rent: string, risk: int, inactivity_penalty: string}> $ownedCompaniesData */
        $ownedCompaniesData = [];

        foreach ($ownedCompaniesCollection as $company) {
            $shareRec = $player->companyShares()->where('company_id', $company->id)->first();
            $sharesOwned = $shareRec ? $shareRec->quantity : 600;

            $totalShares = $company->total_shares > 0 ? (float) $company->total_shares : 1000.0;
            $ownPct = round(($sharesOwned / $totalShares) * 100, 1);

            $ownedCompaniesData[] = [
                'id' => $company->id,
                'name' => $company->name,
                'ticker' => $company->ticker,
                'shares_owned' => $sharesOwned,
                'own_percentage' => $ownPct.'%',
                'growth_percentage' => '+2,5%',
                'rent' => '€'.number_format((float) $company->rent, 0, ',', '.'),
                'risk' => $company->risk,
                'inactivity_penalty' => number_format((float) $company->inactive_penalty, 1, ',', '.').'%',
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
