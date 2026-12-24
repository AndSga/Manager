<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Player;
use Database\Seeders\CompanySeeder;
use Database\Seeders\NovaSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LobbyController extends Controller
{
    /**
     * Display the main game lobby.
     * At each open, creates a new game instance in the DB with status 'LOBBY' and a 6-digit code.
     */
    public function index(Request $request): View|Response|JsonResponse
    {
        // 1. Generate unique 6-digit random code
        do {
            $code = random_int(100000, 999999);
        } while (Game::where('code', $code)->exists());

        // 2. Create the game instance in the DB
        $game = Game::create([
            'name' => 'Manager Live',
            'status' => 'LOBBY',
            'code' => $code,
            'current_turn' => 1,
            'current_phase' => 'TURN_OPEN',
        ]);

        // 3. Save game details in session if session is available
        if ($request->hasSession()) {
            $request->session()->put('game_id', $game->id);
            $request->session()->put('game_code', (string) $game->code);
        }

        // 3b. Give the new game its own copy of the 30 market companies.
        CompanySeeder::seedForGame($game);
        NovaSeeder::seedForGame($game);

        // 4. Fetch registered players (associated with this game or pending)
        $players = Player::where('game_id', $game->id)
            ->orWhereNull('game_id')
            ->orderBy('id', 'asc')
            ->get();

        if ($request->wantsJson() || $request->query('format') === 'json') {
            return response()->json([
                'status' => 'success',
                'game' => $game,
                'players' => $players,
            ]);
        }

        return response()->view('lobby', [
            'game' => $game,
            'players' => $players,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Start the game: change status to RUNNING and redirect to /mainPage with status 303.
     */
    public function start(Request $request): RedirectResponse
    {
        $gameId = $request->input('game_id')
            ?? ($request->hasSession() ? $request->session()->get('game_id') : null);

        $game = $gameId
            ? Game::find($gameId)
            : Game::where('status', 'LOBBY')->latest()->first();

        if ($game instanceof Game) {
            $game->update(['status' => 'RUNNING']);

            // Ensure every game always has its own 30 company rows.
            CompanySeeder::seedForGame($game);
            NovaSeeder::seedForGame($game);
        }

        return redirect('/mainPage', 303);
    }

    /**
     * End the current game: change status to FINISHED and show the final ranking.
     */
    public function end(Request $request): RedirectResponse
    {
        $gameId = $request->input('game_id')
            ?? ($request->hasSession() ? $request->session()->get('game_id') : null);

        $game = $gameId
            ? Game::find($gameId)
            : Game::whereIn('status', ['RUNNING', 'PAUSED'])->latest()->first();

        if ($game instanceof Game && $game->status !== 'FINISHED') {
            $game->update([
                'status' => 'FINISHED',
                'current_phase' => 'TURN_CLOSE',
            ]);
        }

        return redirect('/finalRank?source=mainPage', 303);
    }

    /**
     * Display the main game screen after starting the game.
     */
    public function mainPage(Request $request): View|Response|RedirectResponse
    {
        $gameId = $request->hasSession() ? $request->session()->get('game_id') : null;
        $game = $gameId ? Game::find($gameId) : Game::latest()->first();

        if ($game instanceof Game && $game->status === 'FINISHED') {
            return redirect('/finalRank?source=mainPage', 303);
        }

        return response()->view('main_page', [
            'game' => $game,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Return the current game status and players list for real-time polling.
     */
    public function status(Request $request): JsonResponse
    {
        $gameId = $request->query('game_id')
            ?? ($request->hasSession() ? $request->session()->get('game_id') : null);

        $game = $gameId
            ? Game::find($gameId)
            : Game::latest()->first();

        $players = $game
            ? Player::where('game_id', $game->id)->orWhereNull('game_id')->pluck('name')
            : Player::pluck('name');

        $playerId = $request->hasSession() ? $request->session()->get('player_id') : null;
        $hasPlayer = $playerId && Player::whereKey($playerId)->exists();

        return response()->json([
            'status' => $game ? $game->status : 'LOBBY',
            'code' => $game ? (string) $game->code : null,
            'players' => $players,
            'has_player' => (bool) $hasPlayer,
        ]);
    }
}
