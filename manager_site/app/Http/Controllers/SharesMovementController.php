<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Holding;
use App\Models\NovaToken;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SharesMovementController extends Controller
{
    /**
     * Display the Buy/Sell Shares operations page.
     */
    public function create(Request $request, mixed $player_id = null): View|Response
    {
        // 1. Fetch active player and verify registration
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        // If player_id parameter is explicitly provided in URL route (e.g. /{player_id}/SharesMovement)
        if ($player_id !== null) {
            if (! is_numeric($player_id) || (int) $player_id <= 0 || (string) (int) $player_id !== (string) $player_id) {
                return response('Shares movement data not found', 400, [
                    'Location' => '/dashboard',
                ]);
            }

            $player = Player::find((int) $player_id);

            if (! $player instanceof Player) {
                return response('Page not found', 404, [
                    'Location' => '/dashboard',
                ]);
            }
        } else {
            $player = $activePlayer;
        }

        // 2. Fetch companies, other players, and holdings
        $gameId = $this->currentGameId($request, $player);
        $companies = Company::query()->forGame($gameId)->orderBy('name')->get();
        $otherPlayers = Player::query()
            ->forGame($gameId)
            ->where('id', '!=', $player->id)
            ->orderBy('name')
            ->get();

        // Player's holdings where they are partner
        $playerHoldings = $player->holdings()->withPivot(['capital_supplied', 'own_percentage'])->get();
        $otherHoldings = Holding::whereNotIn('id', $playerHoldings->pluck('id'))->orderBy('name')->get();

        // Owned shares directly by the player
        $playerShares = $player->companyShares()->where('quantity', '>', 0)->with('company')->get();

        // Owned shares by player's holdings
        $holdingShares = [];
        foreach ($playerHoldings as $h) {
            $shares = $h->companyShares()->where('quantity', '>', 0)->with('company')->get();
            $holdingShares[$h->id] = $shares;
        }

        $nova = NovaToken::where('game_id', $gameId)->first();

        $prefill = [
            'company_id' => $request->query('company_id') ?? session('prefill.company_id'),
            'quantity' => $request->query('quantity') ?? $request->query('shares') ?? session('prefill.quantity'),
            'shares' => $request->query('quantity') ?? $request->query('shares') ?? session('prefill.shares'),
            'price' => $request->query('price') ?? session('prefill.price'),
            'seller_id' => $request->query('seller_id') ?? session('prefill.seller_id'),
            'seller_type' => $request->query('seller_type') ?? session('prefill.seller_type'),
            'target_type' => $request->query('target_type') ?? $request->query('seller_type') ?? session('prefill.target_type'),
        ];

        return response()->view('operations', [
            'player' => $player,
            'companies' => $companies,
            'players' => $otherPlayers,
            'playerHoldings' => $playerHoldings,
            'otherHoldings' => $otherHoldings,
            'playerShares' => $playerShares,
            'holdingShares' => $holdingShares,
            'prefill' => $prefill,
            'nova' => $nova,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Store and execute the shares movement (Buy or Sell).
     */
    public function store(Request $request, mixed $player_id = null): RedirectResponse|JsonResponse|Response
    {
        $actionType = strtoupper((string) ($request->input('action_type') ?? $request->input('type', 'BUY')));

        if ($actionType === 'SELL') {
            return app(SellSharesController::class)->sell($request, $player_id);
        }

        return app(BuySharesController::class)->buy($request, $player_id);
    }

    /**
     * Support invokable controller call.
     */
    public function __invoke(Request $request, mixed $player_id = null): View|Response|RedirectResponse|JsonResponse
    {
        if ($request->isMethod('post')) {
            return $this->store($request, $player_id);
        }

        return $this->create($request, $player_id);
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
