<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Game;
use App\Models\Player;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    /**
     * Mostra la vista iniziale con il form per la registrazione del giocatore.
     */
    public function create(): View
    {
        return view('registration');
    }

    /**
     * Registra il nuovo giocatore e risponde con status 303 e redirect verso /playerLobby.
     */
    public function register(RegistrationRequest $request): RedirectResponse
    {
        $game = Game::where('code', (string) $request->validated('game_code'))->first();

        if (! $game || $game->status !== 'LOBBY') {
            throw ValidationException::withMessages([
                'game_code' => 'Codice non valido o partita già avviata.',
            ]);
        }

        if ($game->players()->count() >= 15) {
            throw ValidationException::withMessages([
                'game_code' => 'La lobby è piena (massimo 15 giocatori).',
            ]);
        }

        $player = Player::create([
            'game_id' => $game->id,
            'name' => $request->validated('name'),
            'capital' => 1250000,
            'nova_tokens' => 0,
        ]);

        if ($request->hasSession()) {
            $request->session()->put('game_id', $game->id);
            $request->session()->put('player_id', $player->id);
            $request->session()->put('player_name', $player->name);
        }

        return redirect('/playerLobby', 303);
    }

    /**
     * Alias per store standard di Laravel.
     */
    public function store(RegistrationRequest $request): RedirectResponse
    {
        return $this->register($request);
    }

    /**
     * Supporto per invocazione diretta del controller.
     */
    public function __invoke(RegistrationRequest $request): RedirectResponse
    {
        return $this->register($request);
    }
}
