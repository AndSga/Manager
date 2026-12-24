<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CompaniesController extends Controller
{
    /**
     * Display the companies dashboard table.
     */
    public function index(Request $request): View|Response
    {
        $player = $this->resolveActivePlayer($request);

        if (! $player instanceof Player) {
            return response('Giocatore non autenticato o non selezionato', 401, [
                'Location' => '/',
            ]);
        }

        $companies = Company::query()
            ->forGame($this->currentGameId($request, $player))
            ->withSum('growthHistories as cumulative_growth_percentage', 'growth_percentage')
            ->orderBy('id')
            ->get();

        return response()->view('companies.index', [
            'player' => $player,
            'companies' => $companies,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Display the specified company detail page.
     */
    public function show(Request $request, Company $company): View|Response
    {
        $player = $this->resolveActivePlayer($request);

        if (! $player instanceof Player) {
            return response('Giocatore non autenticato o non selezionato', 401, [
                'Location' => '/',
            ]);
        }

        $gameId = $this->currentGameId($request, $player);

        if ($gameId !== null && $company->game_id !== null && (int) $company->game_id !== $gameId) {
            return response('Page not found', 404, [
                'Location' => '/CompaniesDashboard',
            ]);
        }

        return response()->view('companies.show', [
            'player' => $player,
            'company' => $company,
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
