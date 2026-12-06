<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Notification;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DenyTradeController extends Controller
{
    /**
     * Handle incoming request to deny a trade or holding partnership notification.
     * POST /news/deny
     */
    public function __invoke(Request $request): RedirectResponse|JsonResponse|Response
    {
        return $this->deny($request);
    }

    /**
     * Process denying a trade proposal based on notification_id.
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

        // 2. Extract notification_id from request body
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

        // If this is a HOLDING_PARTNERSHIP notification, delegate to HoldingPartnershipController
        if ($notification->type === Notification::TYPE_HOLDING_PARTNERSHIP) {
            return app(HoldingPartnershipController::class)->deny($request);
        }

        // 3. Verify status is PENDING
        if ($notification->status !== Notification::STATUS_PENDING) {
            return $this->errorResponse($request, 'La notifica non è in stato di attesa (stato: '.$notification->status.')', 400);
        }

        // 4. Verify player authorization to deny this notification
        if (! app(NotificationController::class)->canPlayerRespond($activePlayer, $notification)) {
            return $this->errorResponse($request, 'Non sei autorizzato a rifiutare questa richiesta', 403);
        }

        // 5. Update original notification status to REJECTED (Do not create transaction)
        $notification->update(['status' => Notification::STATUS_REJECTED]);

        $details = is_array($notification->details) ? $notification->details : [];
        $companyId = (int) ($details['company_id'] ?? 0);
        $quantity = (int) ($details['quantity'] ?? $details['shares'] ?? 0);
        $company = $this->findCompanyForGame($notification->game_id, $companyId);
        $companyName = $company ? $company->name : "Azienda #{$companyId}";

        $buyer = $notification->sender;
        $seller = $notification->receiver;

        // 6. Send outcome notification to buyer (without buttons to respond: status REJECTED)
        if ($buyer && $seller) {
            Notification::create([
                'game_id' => $notification->game_id,
                'turn_number' => $notification->turn_number ?? 1,
                'type' => Notification::TYPE_BUY_REQUEST,
                'sender_type' => $seller->getMorphClass(),
                'sender_id' => $seller->id,
                'receiver_type' => $buyer->getMorphClass(),
                'receiver_id' => $buyer->id,
                'status' => Notification::STATUS_REJECTED,
                'title' => "Richiesta di acquisto rifiutata: {$quantity} quote {$companyName}",
                'details' => [
                    'company_id' => $companyId,
                    'company_name' => $companyName,
                    'quantity' => $quantity,
                    'price' => $details['price'] ?? null,
                    'total_price' => $details['total_price'] ?? null,
                    'sender_id' => $seller->id,
                    'sender_type' => $seller->getMorphClass(),
                    'receiver_id' => $buyer->id,
                    'receiver_type' => $buyer->getMorphClass(),
                    'outcome' => 'REJECTED',
                ],
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Richiesta di acquisto rifiutata con successo',
                'notification' => $notification->fresh(),
            ], 303, ['Location' => '/dashboard']);
        }

        return redirect('/dashboard', 303)->with('success', 'Richiesta di acquisto rifiutata.');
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
     * 404 response according to OpenAPI specs.
     */
    protected function notFoundResponse(Request $request, string $message): JsonResponse|RedirectResponse|Response
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], 404);
        }

        return response($message, 404);
    }
}
