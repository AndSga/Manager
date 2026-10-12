<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PlayerLobbyController extends Controller
{
    /**
     * Display the player lobby (waiting room).
     * Selects player's name and received capital, and renders the playerLobby view.
     */
    public function index(Request $request): View|Response
    {
        $player = $this->resolveActivePlayer($request);

        $name = $player ? $player->name : 'Giocatore';
        $capital = $player ? (float) $player->capital : 1250000.0;
        $formattedCapital = '€'.number_format($capital, 0, ',', '.');

        return response()->view('playerLobby', [
            'player' => $player,
            'name' => $name,
            'capital' => $capital,
            'formattedCapital' => $formattedCapital,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Resolve the active authenticated player from session or headers/query, with fallback.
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

        if ($playerId) {
            $player = Player::find($playerId);
            if ($player instanceof Player) {
                return $player;
            }
        }

        return Player::latest()->first();
    }
}
