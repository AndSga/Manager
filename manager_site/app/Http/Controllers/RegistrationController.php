<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Player;
use Illuminate\Http\RedirectResponse;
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
     * Registra il nuovo giocatore e risponde con status 303 e redirect verso la route /dashboard.
     */
    public function register(RegistrationRequest $request): RedirectResponse
    {
        $player = Player::where('name', $request->validated('name'))->first() ?? Player::create($request->validated());

        if ($request->hasSession()) {
            $request->session()->put('player_id', $player->id);
            $request->session()->put('player_name', $player->name);
        }

        return redirect('/dashboard', 303);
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
