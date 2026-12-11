<?php

namespace App\Http\Controllers;

use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Notification;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class HoldingPartnershipController extends Controller
{
    /**
     * Accept a holding partnership proposal.
     * POST /news/acceptPartnership
     */
    public function accept(Request $request): RedirectResponse|JsonResponse|Response
    {
        // 1. Authenticate active player
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Player not registered'], 401, [
                    'Location' => '/',
                ]);
            }

            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        // 2. Extract notification_id
        $notificationId = $request->input('notification_id');

        if (! is_numeric($notificationId) || (int) $notificationId <= 0) {
            return $this->notFoundResponse($request, 'Id notifica mancante o non valido');
        }

        $notification = Notification::find((int) $notificationId);

        if (! $notification instanceof Notification) {
            return $this->notFoundResponse($request, 'Notifica non trovata');
        }

        // 3. Verify status
        if ($notification->status !== Notification::STATUS_PENDING) {
            return $this->errorResponse($request, 'La richiesta di partnership non è in attesa (stato: '.$notification->status.')', 400);
        }

        // 4. Verify authorization (must be receiver of the partnership notification)
        if ((int) $notification->receiver_id !== (int) $activePlayer->id && (string) $notification->receiver_type === 'PLAYER') {
            return $this->errorResponse($request, 'Non sei autorizzato a rispondere a questa notifica', 403);
        }

        // Mark this notification as ACCEPTED
        $notification->update(['status' => Notification::STATUS_ACCEPTED]);

        // 5. Extract partners from request or notification details
        $details = is_array($notification->details) ? $notification->details : [];
        $requestPartners = $request->input('partners');
        $partners = is_array($requestPartners) && count($requestPartners) > 0 ? $requestPartners : ($details['partners'] ?? []);
        $proposalId = $details['proposal_id'] ?? null;
        $holdingName = $details['holding_name'] ?? $request->input('holding_name', 'Nuova Holding');

        // 6. Check the answer of each partner
        $allAccepted = false;
        $createdHolding = null;

        if ($proposalId) {
            $proposalNotifications = Notification::where('type', Notification::TYPE_HOLDING_PARTNERSHIP)
                ->where('details->proposal_id', $proposalId)
                ->get();

            $pendingCount = $proposalNotifications->where('status', '!=', Notification::STATUS_ACCEPTED)->count();

            if ($pendingCount === 0) {
                $allAccepted = true;
            }
        } else {
            // If partners array is passed with explicit statuses or single partner
            $allAccepted = true;
        }

        // 7. If all answers are positive ("Accepted"), create the instance in holdings and holding_members
        if ($allAccepted) {
            $createdHolding = DB::transaction(function () use ($notification, $holdingName, $partners) {
                $totalCapital = array_sum(array_column($partners, 'contributed_capital'));

                $holding = Holding::create([
                    'name' => $holdingName,
                    'capital' => $totalCapital,
                    'nova_tokens' => 0,
                    'game_id' => $notification->game_id,
                ]);

                foreach ($partners as $p) {
                    $pid = $p['player_id'];
                    $cap = (float) $p['contributed_capital'];
                    $pct = (float) $p['own_percentage'];

                    $partnerPlayer = Player::find($pid);
                    if ($partnerPlayer) {
                        $partnerPlayer->decrement('capital', $cap);

                        HoldingMember::create([
                            'player_id' => $partnerPlayer->id,
                            'holding_id' => $holding->id,
                            'capital_supplied' => $cap,
                            'own_percentage' => $pct,
                        ]);
                    }
                }

                // Send to each partner a notification with the outcome, no button to respond (status ACCEPTED)
                foreach ($partners as $p) {
                    Notification::create([
                        'game_id' => $notification->game_id,
                        'turn_number' => $notification->turn_number ?? 1,
                        'type' => Notification::TYPE_HOLDING_PARTNERSHIP,
                        'sender_type' => 'HOLDING',
                        'sender_id' => $holding->id,
                        'receiver_type' => 'PLAYER',
                        'receiver_id' => $p['player_id'],
                        'status' => Notification::STATUS_ACCEPTED,
                        'title' => "Holding '{$holdingName}' costituita con successo",
                        'details' => [
                            'holding_id' => $holding->id,
                            'holding_name' => $holdingName,
                            'outcome' => 'ACCEPTED',
                            'partners' => $partners,
                        ],
                    ]);
                }

                return $holding;
            });
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $allAccepted
                    ? "Tutti i soci hanno confermato. Holding '{$holdingName}' creata con successo!"
                    : 'Richiesta di partnership accettata. In attesa degli altri soci.',
                'all_accepted' => $allAccepted,
                'holding' => $createdHolding,
                'notification' => $notification->fresh(),
            ], 303, ['Location' => '/dashboard']);
        }

        return redirect('/dashboard', 303)->with(
            'success',
            $allAccepted
                ? "Tutti i soci hanno confermato. Holding '{$holdingName}' costituita con successo!"
                : 'Richiesta di partnership accettata. In attesa degli altri soci.'
        );
    }

    /**
     * Deny a holding partnership proposal.
     * POST /news/denypartnership
     */
    public function deny(Request $request): RedirectResponse|JsonResponse|Response
    {
        // 1. Authenticate active player
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Player not registered'], 401, [
                    'Location' => '/',
                ]);
            }

            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        // 2. Extract notification_id
        $notificationId = $request->input('notification_id');

        if (! is_numeric($notificationId) || (int) $notificationId <= 0) {
            return $this->notFoundResponse($request, 'Id notifica mancante o non valido');
        }

        $notification = Notification::find((int) $notificationId);

        if (! $notification instanceof Notification) {
            return $this->notFoundResponse($request, 'Notifica non trovata');
        }

        $gameId = $this->currentGameId($request, $activePlayer);

        if (
            $gameId !== null
            && $notification->game_id !== null
            && (int) $notification->game_id !== $gameId
        ) {
            return $this->notFoundResponse($request, 'Notifica non trovata');
        }

        // 3. Verify status
        if ($notification->status !== Notification::STATUS_PENDING) {
            return $this->errorResponse($request, 'La notifica non è in attesa (stato: '.$notification->status.')', 400);
        }

        // 4. Verify authorization
        if ((int) $notification->receiver_id !== (int) $activePlayer->id && (string) $notification->receiver_type === 'PLAYER') {
            return $this->errorResponse($request, 'Non sei autorizzato a rifiutare questa richiesta', 403);
        }

        // 5. Update this notification status to REJECTED
        $notification->update(['status' => Notification::STATUS_REJECTED]);

        $details = is_array($notification->details) ? $notification->details : [];
        $proposalId = $details['proposal_id'] ?? null;
        $requestPartners = $request->input('partners');
        $partners = is_array($requestPartners) && count($requestPartners) > 0 ? $requestPartners : ($details['partners'] ?? []);
        $holdingName = $details['holding_name'] ?? $request->input('holding_name', 'Holding');

        // Cancel other pending notifications for this proposal
        if ($proposalId) {
            Notification::where('type', Notification::TYPE_HOLDING_PARTNERSHIP)
                ->where('details->proposal_id', $proposalId)
                ->where('status', Notification::STATUS_PENDING)
                ->update(['status' => Notification::STATUS_CANCELLED]);
        }

        // Do not create the instance in holdings and holding_members.
        // Send a notification to each partner with the outcome, no button to respond (status REJECTED).
        foreach ($partners as $p) {
            Notification::create([
                'game_id' => $notification->game_id,
                'turn_number' => $notification->turn_number ?? 1,
                'type' => Notification::TYPE_HOLDING_PARTNERSHIP,
                'sender_type' => 'PLAYER',
                'sender_id' => $activePlayer->id,
                'receiver_type' => 'PLAYER',
                'receiver_id' => $p['player_id'],
                'status' => Notification::STATUS_REJECTED,
                'title' => "Costituzione holding '{$holdingName}' rifiutata da {$activePlayer->name}",
                'details' => [
                    'holding_name' => $holdingName,
                    'declined_by' => $activePlayer->name,
                    'outcome' => 'REJECTED',
                    'partners' => $partners,
                ],
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Proposta per la holding '{$holdingName}' rifiutata. Nessuna holding creata.",
                'notification' => $notification->fresh(),
            ], 303, ['Location' => '/dashboard']);
        }

        return redirect('/dashboard', 303)->with('success', "Proposta per la holding '{$holdingName}' rifiutata.");
    }

    /**
     * Resolve active player.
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

    /**
     * Standard error response.
     */
    protected function errorResponse(Request $request, string $message, int $statusCode): JsonResponse|RedirectResponse|Response
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message, 'error' => $message], $statusCode, [
                'Location' => '/dashboard',
            ]);
        }

        if ($statusCode === 403) {
            return response($message, 403);
        }

        return redirect('/dashboard', 303)->with('error', $message);
    }

    /**
     * 404 response.
     */
    protected function notFoundResponse(Request $request, string $message): JsonResponse|RedirectResponse|Response
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], 404);
        }

        return response($message, 404);
    }
}
