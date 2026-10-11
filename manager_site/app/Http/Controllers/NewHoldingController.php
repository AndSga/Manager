<?php

namespace App\Http\Controllers;

use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class NewHoldingController extends Controller
{
    /**
     * Display the New Holding page with the form.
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

        if ($player_id === null) {
            $player_id = $activePlayer->id;
        }

        // 2. Validate player_id is a valid positive integer
        if (! is_numeric($player_id) || (int) $player_id <= 0 || (string) (int) $player_id !== (string) $player_id) {
            return response('New holding data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        // 3. Find player or 404
        $player = Player::find((int) $player_id);

        if (! $player instanceof Player) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // 4. Gather other players to form holding with
        $players = Player::where('id', '!=', $player->id)->orderBy('name')->get();

        return response()->view('new_holding', [
            'player' => $player,
            'players' => $players,
            'otherPlayers' => $players,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Store and create a new holding.
     */
    public function store(Request $request, mixed $player_id = null): RedirectResponse|JsonResponse|Response
    {
        // 1. Fetch active player
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        if ($player_id === null) {
            $player_id = $activePlayer->id;
        }

        // 2. Validate player_id
        if (! is_numeric($player_id) || (int) $player_id <= 0 || (string) (int) $player_id !== (string) $player_id) {
            return response('New holding data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        // 3. Find founder player or 404
        $player = Player::find((int) $player_id);

        if (! $player instanceof Player) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // 4. Validate input
        $holdingName = trim((string) $request->input('name'));
        $playerCapital = (float) $request->input('player_capital', 0);
        $partnerCapital = (float) $request->input('partner_capital', 0);
        $partnerTarget = $request->input('partner', 'system');

        if ($holdingName === '' || $playerCapital <= 0 || $partnerCapital <= 0) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Dati della holding non validi'], 422);
            }

            return redirect()->to("/api/v1/{$player->id}/NewHolding")->with('error', 'Dati della holding non validi');
        }

        if ((float) $player->capital < $playerCapital) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Capitale insufficiente per costituire la holding'], 422);
            }

            return redirect()->to("/api/v1/{$player->id}/NewHolding")->with('error', 'Capitale insufficiente');
        }

        $partnerPlayer = null;
        if ($partnerTarget !== 'system' && $partnerTarget !== null && $partnerTarget !== '') {
            $partnerPlayer = Player::find((int) $partnerTarget);
            if (! $partnerPlayer instanceof Player || $partnerPlayer->id === $player->id) {
                return response('Socio non valido', 400, [
                    'Location' => "/api/v1/{$player->id}/NewHolding",
                ]);
            }

            if ((float) $partnerPlayer->capital < $partnerCapital) {
                if ($request->wantsJson()) {
                    return response()->json(['error' => 'Il socio non ha capitale sufficiente'], 422);
                }

                return redirect()->to("/api/v1/{$player->id}/NewHolding")->with('error', 'Il socio non ha capitale sufficiente');
            }
        }

        // 5. Calculate totals and percentages
        $totalCapital = $playerCapital + $partnerCapital;
        $playerPct = round(($playerCapital / $totalCapital) * 100, 2);
        $partnerPct = round(($partnerCapital / $totalCapital) * 100, 2);

        // 6. Create Holding
        $holding = Holding::create([
            'name' => $holdingName,
            'capital' => $totalCapital,
            'nova_tokens' => 0,
        ]);

        // 7. Deduct capitals
        $player->capital = (float) $player->capital - $playerCapital;
        $player->save();

        HoldingMember::create([
            'player_id' => $player->id,
            'holding_id' => $holding->id,
            'capital_supplied' => $playerCapital,
            'own_percentage' => $playerPct,
        ]);

        if ($partnerPlayer instanceof Player) {
            $partnerPlayer->capital = (float) $partnerPlayer->capital - $partnerCapital;
            $partnerPlayer->save();

            HoldingMember::create([
                'player_id' => $partnerPlayer->id,
                'holding_id' => $holding->id,
                'capital_supplied' => $partnerCapital,
                'own_percentage' => $partnerPct,
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Holding {$holding->name} costituita con successo",
                'holding_id' => $holding->id,
                'capital' => $holding->capital,
            ]);
        }

        return redirect()->to("/api/v1/{$player->id}/NewHolding")->with('success', "Holding {$holding->name} costituita con successo!");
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
