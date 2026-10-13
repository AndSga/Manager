<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\GameEvent;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Notification;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HoldingController extends Controller
{
    /**
     * Display every information and detail of the selected holding.
     */
    public function show(Request $request, mixed $player_id, mixed $holding_id = null): View|Response
    {
        // 1. Fetch the active player
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        // 2. Validate player_id
        if (! is_numeric($player_id) || (int) $player_id <= 0 || (string) (int) $player_id !== (string) $player_id) {
            return response('Holdings data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        // 3. Find player
        $player = Player::find((int) $player_id);

        if (! $player instanceof Player) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // 4. Validate holding_id
        if ($holding_id === null || (is_string($holding_id) && trim($holding_id) === '')) {
            return response('Holdings data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        // If holding_id is numeric, must be > 0
        if (is_numeric($holding_id) && ((int) $holding_id <= 0 || (string) (int) $holding_id !== (string) $holding_id)) {
            return response('Holdings data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        // 5. Find the selected holding
        $holdingModel = null;
        if (is_numeric($holding_id)) {
            $holdingModel = Holding::find((int) $holding_id);
        }
        if (! $holdingModel && is_string($holding_id)) {
            $holdingModel = Holding::where('name', $holding_id)->first();
        }

        if (! $holdingModel instanceof Holding) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // 6. Partners
        $partnersList = $holdingModel->members->pluck('name')->all();
        $partnersFormatted = ! empty($partnersList) ? implode(', ', $partnersList) : 'N/A';

        // 7. Shares owned table
        $sharesOwnedRecords = $holdingModel->companyShares()->with('company')->get();
        /** @var list<array{company_id: int, company_name: string, ticker: string, shares: int, share_value: string, growth_percentage: string}> $sharesOwned */
        $sharesOwned = [];
        $totalShares = 0;

        foreach ($sharesOwnedRecords as $shareRecord) {
            $company = $shareRecord->company;
            if ($company instanceof Company) {
                $totalShares += $shareRecord->quantity;
                $sharesOwned[] = [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'ticker' => $company->ticker,
                    'shares' => $shareRecord->quantity,
                    'share_value' => '€'.number_format((float) $company->shares_value, 0, ',', '.'),
                    'growth_percentage' => '+0,0%',
                ];
            }
        }

        // Prepare unified holding representation
        $holdingData = [
            'id' => $holdingModel->id,
            'name' => $holdingModel->name,
            'capital' => $holdingModel->capital,
            'formatted_capital' => '€'.number_format((float) $holdingModel->capital, 0, ',', '.'),
            'partners_name' => $partnersFormatted,
            'total_shares' => $totalShares,
            'total_nova_tokens' => $holdingModel->nova_tokens,
        ];

        // 8. Movements: last movements of the holding
        /** @var list<array{type: string, description: string, amount?: int|float, date?: string}> $movements */
        $movements = [];
        foreach ($sharesOwned as $shareItem) {
            $movements[] = [
                'type' => 'BUY',
                'description' => "Acquisto {$shareItem['shares']} quote {$shareItem['company_name']}",
                'amount' => 0,
                'date' => date('Y-m-d'),
            ];
        }

        // 9. Extract owned companies
        $ownedCompanies = [];
        foreach ($holdingModel->ownedCompanies as $company) {
            $ownedCompanies[] = [
                'id' => $company->id,
                'name' => $company->name,
                'ticker' => $company->ticker,
                'own_percentage' => '100,0%',
                'growth_percentage' => '+0,0%',
                'rent' => '€'.number_format((float) $company->rent, 0, ',', '.'),
                'risk' => $company->risk,
                'inactive_penalty' => number_format((float) $company->inactive_penalty, 1, ',', '.').'%',
            ];
        }

        return response()->view('holdings.show', [
            'player' => $player,
            'holding' => $holdingData,
            'movements' => $movements,
            'shares_owned' => $sharesOwned,
            'owned_companies' => $ownedCompanies,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Display the new holdings creation page.
     * Selects all players and their capitals, and selected existing holdings.
     */
     public function newHoldings(Request $request): View|Response
     {
         $player = $this->resolveActivePlayer($request);

         if (! $player instanceof Player) {
             return response('Player not registered', 401, [
                 'Location' => '/',
             ]);
         }

         // Select all players and their capital
         $allPlayers = Player::orderBy('name')->get();
         $otherPlayers = Player::where('id', '!=', $player->id)->orderBy('name')->get();

         // Select existing holdings with their members to verify rule:
         // two holdings can have only one partner in common
         $existingHoldings = Holding::with('members')->get();
         $existingHoldingsPartners = $existingHoldings->map(function ($h) {
             return $h->members->pluck('id')->map(fn ($id) => (int) $id)->all();
         })->values()->all();

         return response()->view('new_holding', [
             'player' => $player,
             'players' => $otherPlayers,
             'otherPlayers' => $otherPlayers,
             'allPlayers' => $allPlayers,
             'existingHoldings' => $existingHoldings,
             'existingHoldingsPartners' => $existingHoldingsPartners,
             'allowSystem' => false,
         ], 200, [
             'Content-Type' => 'text/html',
         ]);
     }

     /**
      * Initiate holding creation: validate rules and send partnership notifications to chosen players.
      * Does NOT create the holding in the database immediately.
      */
     public function createHolding(Request $request): RedirectResponse|JsonResponse|Response
     {
         $activePlayer = $this->resolveActivePlayer($request);

         if (! $activePlayer instanceof Player) {
             if ($request->wantsJson()) {
                 return response()->json(['message' => 'Player not registered'], 401);
             }

             return response('Player not registered', 401, [
                 'Location' => '/',
             ]);
         }

         $holdingName = trim((string) ($request->input('holding_name') ?: $request->input('name', '')));

         if ($holdingName === '') {
             return $this->holdingErrorResponse($request, 'Il nome della holding è obbligatorio.', 400);
         }

         // Parse partners: support both OpenAPI HoldingNotificationObject JSON array and HTML form fields
         $rawPartners = $request->input('partners');
         $partners = [];

         if (is_array($rawPartners)) {
             foreach ($rawPartners as $item) {
                 if (is_array($item) && isset($item['player_id']) && is_numeric($item['player_id']) && (int) $item['player_id'] > 0) {
                     $partners[] = [
                         'player_id' => (int) $item['player_id'],
                         'contributed_capital' => (float) ($item['contributed_capital'] ?? 0),
                     ];
                 }
             }
         } else {
             // Fallback from traditional form inputs
             $creatorCapital = (float) ($request->input('player_capital') ?: $request->input('creator_capital', 0));
             $partners[] = [
                 'player_id' => (int) $activePlayer->id,
                 'contributed_capital' => $creatorCapital,
             ];

             $partner2Id = $request->input('partner') ?: $request->input('partner_select');
             if ($partner2Id && is_numeric($partner2Id) && (int) $partner2Id > 0) {
                 $partners[] = [
                     'player_id' => (int) $partner2Id,
                     'contributed_capital' => (float) ($request->input('partner_capital') ?: 0),
                 ];
             }

             $partner3Id = $request->input('partner_select_3');
             if ($partner3Id && is_numeric($partner3Id) && (int) $partner3Id > 0) {
                 $partners[] = [
                     'player_id' => (int) $partner3Id,
                     'contributed_capital' => (float) ($request->input('partner_capital_3') ?: 0),
                 ];
             }

             $partner4Id = $request->input('partner_select_4');
             if ($partner4Id && is_numeric($partner4Id) && (int) $partner4Id > 0) {
                 $partners[] = [
                     'player_id' => (int) $partner4Id,
                     'contributed_capital' => (float) ($request->input('partner_capital_4') ?: 0),
                 ];
             }
         }

         // Ensure creator is present in partners list
         $hasCreator = false;
         foreach ($partners as $p) {
             if ((int) $p['player_id'] === (int) $activePlayer->id) {
                 $hasCreator = true;
                 break;
             }
         }

         if (! $hasCreator) {
             $creatorCap = (float) ($request->input('player_capital') ?: 100000);
             array_unshift($partners, [
                 'player_id' => (int) $activePlayer->id,
                 'contributed_capital' => $creatorCap,
             ]);
         }

         // Rule 1: The select must be at least two, for a maximum of four
         $partnerCount = count($partners);
         if ($partnerCount < 2 || $partnerCount > 4) {
             return $this->holdingErrorResponse($request, 'La holding deve avere almeno due soci e al massimo quattro soci.', 400);
         }

         // Rule 2: Distinct partners (no duplicates)
         $partnerIds = array_map(fn ($p) => (int) $p['player_id'], $partners);
         if (count($partnerIds) !== count(array_unique($partnerIds))) {
             return $this->holdingErrorResponse($request, 'I soci della holding devono essere tutti diversi.', 400);
         }

         // Fetch partners from DB
         $dbPlayers = Player::whereIn('id', $partnerIds)->get()->keyBy('id');
         if ($dbPlayers->count() !== count($partnerIds)) {
             return $this->holdingErrorResponse($request, 'Uno o più soci selezionati non esistono.', 400);
         }

         // Validate capitals
         foreach ($partners as $partner) {
             $cap = (float) $partner['contributed_capital'];
             if ($cap < 1.00) {
                 return $this->holdingErrorResponse($request, 'La quota conferita da ciascun socio deve essere di almeno €1.00.', 400);
             }

             $dbP = $dbPlayers->get($partner['player_id']);
             if ($cap > (float) $dbP->capital) {
                 return $this->holdingErrorResponse(
                     $request,
                     "Il socio {$dbP->name} non dispone di capitale sufficiente (€".number_format($dbP->capital, 2).") per conferire €".number_format($cap, 2).'.',
                     400
                 );
             }
         }

         // Rule 3: Two holdings can have only one partner in common
         $existingHoldings = Holding::with('members')->get();
         foreach ($existingHoldings as $exHolding) {
             $existingMemberIds = $exHolding->members->pluck('id')->map(fn ($id) => (int) $id)->all();
             $commonPartners = array_intersect($partnerIds, $existingMemberIds);

             if (count($commonPartners) > 1) {
                 $commonNames = Player::whereIn('id', $commonPartners)->pluck('name')->implode(', ');

                 return $this->holdingErrorResponse(
                     $request,
                     "Regola violata: due holding possono avere un solo socio in comune. Soci in comune con '{$exHolding->name}': {$commonNames}.",
                     400
                 );
             }
         }

         // Calculate total capital and percentages
         $totalCapital = array_sum(array_column($partners, 'contributed_capital'));
         $allPartnersDetails = [];

         foreach ($partners as $part) {
             $p = $dbPlayers->get($part['player_id']);
             $cap = (float) $part['contributed_capital'];
             $pct = $totalCapital > 0 ? round(($cap / $totalCapital) * 100, 2) : 0.0;
             $allPartnersDetails[] = [
                 'player_id' => $p->id,
                 'name' => $p->name,
                 'contributed_capital' => $cap,
                 'own_percentage' => $pct,
             ];
         }

         $proposalId = 'holding_prop_'.bin2hex(random_bytes(8));

         // Send notification to each chosen partner (excluding the creator)
         $invitedPartners = array_filter($partners, fn ($part) => (int) $part['player_id'] !== (int) $activePlayer->id);

         foreach ($invitedPartners as $invited) {
             $invitedPlayer = $dbPlayers->get($invited['player_id']);

             Notification::create([
                 'game_id' => $activePlayer->game_id ?? $invitedPlayer->game_id,
                 'turn_number' => 1,
                 'type' => Notification::TYPE_HOLDING_PARTNERSHIP,
                 'sender_type' => 'PLAYER',
                 'sender_id' => $activePlayer->id,
                 'receiver_type' => 'PLAYER',
                 'receiver_id' => $invitedPlayer->id,
                 'status' => Notification::STATUS_PENDING,
                 'title' => substr("Richiesta partnership: {$holdingName}", 0, 50),
                 'details' => [
                     'proposal_id' => $proposalId,
                     'holding_name' => $holdingName,
                     'creator_id' => $activePlayer->id,
                     'creator_name' => $activePlayer->name,
                     'contributed_capital' => (float) $invited['contributed_capital'],
                     'total_capital' => (float) $totalCapital,
                     'partners' => $allPartnersDetails,
                 ],
             ]);
         }

         // Clicking the button the creation passes in the waiting status, and send notification.
         // Do not create the object in the database yet. Return 303 to dashboard.
         if ($request->wantsJson()) {
             return response()->json([
                 'success' => true,
                 'message' => 'Richiesta di partnership inviata ai soci.',
                 'proposal_id' => $proposalId,
             ], 303, ['Location' => '/dashboard']);
         }

         return redirect('/dashboard', 303)->with('success', 'Richiesta di creazione holding inviata ai soci con successo. In attesa di accettazione.');
     }

     /**
      * Finalize holding creation when every chosen partner has accepted.
      */
     public static function finalizeHoldingCreation(Notification $notification): ?Holding
     {
         $details = is_array($notification->details) ? $notification->details : [];
         $holdingName = $details['holding_name'] ?? 'Nuova Holding';
         $partners = $details['partners'] ?? [];

         if (empty($partners)) {
             return null;
         }

         return DB::transaction(function () use ($notification, $holdingName, $partners) {
             $totalCapital = array_sum(array_column($partners, 'contributed_capital'));

             // 1. Create Holding
             $holding = Holding::create([
                 'name' => $holdingName,
                 'capital' => $totalCapital,
                 'nova_tokens' => 0,
                 'game_id' => $notification->game_id,
             ]);

             $partnerNames = [];

             // 2. Deduct capital and add HoldingMember for each partner
             foreach ($partners as $partnerData) {
                 $player = Player::find($partnerData['player_id']);
                 if ($player instanceof Player) {
                     $cap = (float) $partnerData['contributed_capital'];
                     $pct = (float) $partnerData['own_percentage'];

                     $player->decrement('capital', $cap);

                     HoldingMember::create([
                         'player_id' => $player->id,
                         'holding_id' => $holding->id,
                         'capital_supplied' => $cap,
                         'own_percentage' => $pct,
                     ]);

                     $partnerNames[] = $player->name;
                 }
             }

             // 3. Record GameEvent
             if (Schema::hasTable('game_events')) {
                 $membersString = implode(', ', $partnerNames);
                 GameEvent::create([
                     'game_id' => $notification->game_id,
                     'turn_number' => $notification->turn_number ?? 1,
                     'title' => 'Costituzione Nuova Holding',
                     'body' => "È stata costituita la nuova holding '{$holdingName}' con un capitale sociale di €".number_format($totalCapital, 2, ',', '.')." dai soci: {$membersString}.",
                 ]);
             }

             return $holding;
         });
     }

     /**
      * Return standardized error response for holding actions.
      */
     private function holdingErrorResponse(Request $request, string $message, int $status = 400): JsonResponse|RedirectResponse|Response
     {
         if ($request->wantsJson()) {
             return response()->json(['message' => $message, 'error' => $message], $status);
         }

         return redirect()->to('/newHoldings')->with('error', $message);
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

