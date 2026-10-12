<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Player;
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
        }

        return redirect('/mainPage', 303);
    }

    /**
     * Display the main game screen after starting the game.
     */
    public function mainPage(Request $request): View|Response
    {
        $gameId = $request->hasSession() ? $request->session()->get('game_id') : null;
        $game = $gameId ? Game::find($gameId) : Game::latest()->first();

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

        return response()->json([
            'status' => $game ? $game->status : 'LOBBY',
            'code' => $game ? (string) $game->code : null,
            'players' => $players,
        ]);
    }
}
