<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProposalController extends Controller
{
    /**
     * Handle incoming proposal redirection request.
     * POST /news/propose
     */
    public function __invoke(Request $request): RedirectResponse|JsonResponse|Response
    {
        return $this->propose($request);
    }

    /**
     * Extract information of the SELL_PROPOSAL from the notification and redirect to /operations with prefilled form values.
     */
    public function propose(Request $request): RedirectResponse|JsonResponse|Response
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

        // 3. Extract information of the SELL_PROPOSAL from the notification
        $details = is_array($notification->details) ? $notification->details : [];

        $companyId = $details['company_id'] ?? null;
        $quantity = (int) ($details['quantity'] ?? $details['shares'] ?? 1);
        $price = isset($details['price']) ? (float) $details['price'] : null;

        $sellerId = $details['sender_id'] ?? $notification->sender_id;
        $sellerType = $details['sender_type'] ?? $notification->sender_type ?? 'PLAYER';

        $prefillData = [
            'company_id' => $companyId,
            'quantity' => $quantity,
            'shares' => $quantity,
            'price' => $price,
            'seller_id' => $sellerId,
            'seller_type' => $sellerType,
            'target_type' => $sellerType,
            'mode' => 'BUY',
        ];

        // Store prefill in session for the view
        if ($request->hasSession()) {
            $request->session()->flash('prefill', $prefillData);
        }

        $redirectUrl = '/operations?'.http_build_query(array_filter($prefillData, fn ($val) => $val !== null));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Reindirizzamento alla schermata acquisti con dati della proposta precompilati',
                'redirect_url' => $redirectUrl,
                'proposal' => $prefillData,
            ], 303, ['Location' => $redirectUrl]);
        }

        return redirect($redirectUrl, 303);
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
