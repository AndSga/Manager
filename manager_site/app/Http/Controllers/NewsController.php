<?php

namespace App\Http\Controllers;

use App\Models\GameEvent;
use App\Models\Holding;
use App\Models\Notification;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * In-memory event registry for dynamic mock events (useful for tests).
     *
     * @var list<array{id: int|string, title: string, description: string, category?: string, timestamp?: string, created_at?: string}>
     */
    protected static array $mockEvents = [];

    /**
     * Add a mock event (useful for tests and real-time simulations).
     *
     * @param  array{id?: int|string, title: string, description: string, category?: string, timestamp?: string, created_at?: string}  $event
     */
    public static function addMockEvent(array $event): void
    {
        $id = $event['id'] ?? (count(self::$mockEvents) + 100);
        $timestamp = $event['timestamp'] ?? $event['created_at'] ?? now()->toDateTimeString();

        array_unshift(self::$mockEvents, [
            'id' => $id,
            'title' => $event['title'],
            'description' => $event['description'],
            'category' => $event['category'] ?? 'Mercato',
            'timestamp' => $timestamp,
            'created_at' => $timestamp,
        ]);
    }

    /**
     * Clear mock events (useful for testing isolation).
     */
    public static function clearMockEvents(): void
    {
        self::$mockEvents = [];
    }

    /**
     * Display the list of news (events and notifications), or return JSON if requested.
     */
    public function index(Request $request): View|Response|JsonResponse
    {
        // 1. Fetch active player and verify registration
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

        // 2. Extract news events (game_events table & mock events) for current game
        $gameId = $this->currentGameId($request, $activePlayer);
        $events = $this->fetchEvents($gameId);

        // 3. Extract notifications filtered for active player and current game
        $notifications = $this->fetchNotificationsForPlayer($activePlayer, $gameId);

        // 4. Combine into a unified feed of news items
        $feed = array_merge($events, $notifications);

        // Sort descending by timestamp / id (LIFO: last arrived, first shown)
        usort($feed, function ($a, $b) {
            $timeA = strtotime((string) ($a['timestamp'] ?? '')) ?: 0;
            $timeB = strtotime((string) ($b['timestamp'] ?? '')) ?: 0;
            if ($timeA === $timeB) {
                return ((int) ($b['raw_id'] ?? 0)) <=> ((int) ($a['raw_id'] ?? 0));
            }

            return $timeB <=> $timeA;
        });

        // 5. Apply filters if requested via query parameters
        $filterType = $request->query('type', 'all'); // 'all', 'event', 'notification'
        $filterNotifType = $request->query('notif_type', 'all'); // 'all', 'BUY_REQUEST', 'SELL_PROPOSAL'

        $filteredFeed = array_filter($feed, function ($item) use ($filterType, $filterNotifType) {
            if ($filterType !== 'all' && $item['item_type'] !== $filterType) {
                return false;
            }
            if ($filterNotifType !== 'all') {
                if ($item['item_type'] !== 'notification' || ($item['notif_type'] ?? '') !== $filterNotifType) {
                    return false;
                }
            }

            return true;
        });

        if ($request->wantsJson() || $request->ajax() || $request->query('format') === 'json') {
            return response()->json([
                'success' => true,
                'feed' => array_values($filteredFeed),
                'events' => $events,
                'notifications' => $notifications,
                'count' => count($filteredFeed),
            ]);
        }

        return response()->view('news', [
            'player' => $activePlayer,
            'feed' => array_values($filteredFeed),
            'events' => $events,
            'notifications' => $notifications,
            'filterType' => $filterType,
            'filterNotifType' => $filterNotifType,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Dedicated real-time feed endpoint for client polling and real-time updates.
     */
    public function feed(Request $request): JsonResponse|Response
    {
        $request->headers->set('Accept', 'application/json');

        return $this->index($request);
    }

    /**
     * Fetch news events from game_events and events tables, plus mock events.
     *
     * Game events are scoped to the game currently being played; when no game
     * context exists only legacy events (game_id null) are returned.
     *
     * @return list<array<string, mixed>>
     */
    protected function fetchEvents(?int $gameId = null): array
    {
        $result = [];

        // 1. Fetch from game_events table if present
        if (Schema::hasTable('game_events')) {
            $gameEvents = GameEvent::query()
                ->when($gameId === null, fn ($query) => $query->whereNull('game_id'))
                ->when($gameId !== null, fn ($query) => $query->where('game_id', $gameId))
                ->orderBy('id', 'desc')
                ->get();
            foreach ($gameEvents as $ev) {
                $date = $ev->created_at ? $ev->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i');
                $result[] = [
                    'id' => 'event_'.$ev->id,
                    'raw_id' => $ev->id,
                    'item_type' => 'event',
                    'title' => $ev->title,
                    'description' => $ev->body,
                    'category' => 'Evento',
                    'is_clickable' => false,
                    'formatted_date' => $date,
                    'timestamp' => (string) ($ev->created_at ?? now()->toDateTimeString()),
                ];
            }
        }

        // 2. Fetch from legacy events table if present.
        // Legacy rows have no game_id, so only expose them when there is no active game context.
        if ($gameId === null && Schema::hasTable('events')) {
            $dbRows = DB::table('events')->orderBy('id', 'desc')->get();
            foreach ($dbRows as $row) {
                $rowArray = (array) $row;
                $date = isset($rowArray['created_at']) ? Carbon::parse((string) $rowArray['created_at'])->format('d/m/Y H:i') : now()->format('d/m/Y H:i');
                $result[] = [
                    'id' => 'event_legacy_'.($rowArray['id'] ?? uniqid()),
                    'raw_id' => $rowArray['id'] ?? 0,
                    'item_type' => 'event',
                    'title' => (string) ($rowArray['title'] ?? 'Notizia di Mercato'),
                    'description' => (string) ($rowArray['description'] ?? $rowArray['content'] ?? ''),
                    'category' => (string) ($rowArray['category'] ?? 'Notizia'),
                    'is_clickable' => false,
                    'formatted_date' => $date,
                    'timestamp' => (string) ($rowArray['created_at'] ?? now()->toDateTimeString()),
                ];
            }
        }

        // 3. Prepend mock events (useful for tests)
        foreach (self::$mockEvents as $mock) {
            $date = isset($mock['timestamp']) ? Carbon::parse((string) $mock['timestamp'])->format('d/m/Y H:i') : now()->format('d/m/Y H:i');
            $result[] = [
                'id' => 'mock_'.$mock['id'],
                'raw_id' => $mock['id'],
                'item_type' => 'event',
                'title' => $mock['title'],
                'description' => $mock['description'],
                'category' => $mock['category'] ?? 'Mercato',
                'is_clickable' => false,
                'formatted_date' => $date,
                'timestamp' => (string) ($mock['timestamp'] ?? now()->toDateTimeString()),
            ];
        }

        return $result;
    }

    /**
     * Fetch notifications filtered for the authenticated player:
     * - Every player can see "SELL_PROPOSAL" notifications.
     * - Only the receiver can see "BUY_REQUEST" notifications.
     *
     * @return list<array<string, mixed>>
     */
    protected function fetchNotificationsForPlayer(Player $player, ?int $gameId = null): array
    {
        if (! Schema::hasTable('notifications')) {
            return [];
        }

        $holdingIds = $player->holdings()->pluck('holdings.id')->all();

        // Query notifications filtered by status PENDING and current game
        $query = Notification::query()
            ->where('status', Notification::STATUS_PENDING)
            ->when($gameId === null, fn ($builder) => $builder->whereNull('game_id'))
            ->when($gameId !== null, fn ($builder) => $builder->where('game_id', $gameId))
            ->with(['sender', 'receiver']);

        $notifications = $query->orderBy('id', 'desc')->get();

        $visibleNotifications = [];

        foreach ($notifications as $notif) {
            $canSee = false;

            if ($notif->type === Notification::TYPE_SELL_PROPOSAL) {
                // Every player can see SELL_PROPOSAL
                $canSee = true;
            } elseif ($notif->type === Notification::TYPE_BUY_REQUEST || $notif->type === Notification::TYPE_HOLDING_PARTNERSHIP) {
                // Only the receiver can see BUY_REQUEST or HOLDING_PARTNERSHIP (or sender himself)
                $isDirectReceiver = ($notif->receiver_type === 'PLAYER' || $notif->receiver_type === Player::class)
                    && (int) $notif->receiver_id === (int) $player->id;

                $isHoldingReceiver = ($notif->receiver_type === 'HOLDING' || $notif->receiver_type === Holding::class)
                    && in_array((int) $notif->receiver_id, $holdingIds, true);

                $isSender = ($notif->sender_type === 'PLAYER' || $notif->sender_type === Player::class)
                    && (int) $notif->sender_id === (int) $player->id;

                if ($isDirectReceiver || $isHoldingReceiver || $isSender) {
                    $canSee = true;
                }
            } else {
                $canSee = true;
            }

            if (! $canSee) {
                continue;
            }

            $date = $notif->created_at ? $notif->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i');

            $senderName = $notif->sender ? ($notif->sender->name ?? 'Sistema') : 'Sistema';
            $details = is_array($notif->details) ? $notif->details : [];

            $visibleNotifications[] = [
                'id' => 'notif_'.$notif->id,
                'raw_id' => $notif->id,
                'item_type' => 'notification',
                'notif_type' => $notif->type,
                'title' => $notif->title,
                'description' => $this->buildNotificationDescription($notif),
                'category' => 'Notifica',
                'is_clickable' => true,
                'formatted_date' => $date,
                'timestamp' => (string) ($notif->created_at ?? now()->toDateTimeString()),
                'status' => $notif->status,
                'details' => $details,
                'sender_name' => $senderName,
                'receiver_type' => $notif->receiver_type,
                'receiver_id' => $notif->receiver_id,
                'can_respond' => app(NotificationController::class)->canPlayerRespond($player, $notif),
            ];
        }

        return $visibleNotifications;
    }

    /**
     * Generate user-friendly narrative description from notification attributes.
     */
    protected function buildNotificationDescription(Notification $notif): string
    {
        $details = is_array($notif->details) ? $notif->details : [];
        $senderName = $notif->sender ? ($notif->sender->name ?? 'Un giocatore') : 'Un giocatore';
        $shares = $details['quantity'] ?? $details['shares'] ?? 0;
        $price = isset($details['price']) ? '€'.number_format((float) $details['price'], 0, ',', '.') : (isset($details['price_per_share']) ? '€'.number_format((float) $details['price_per_share'], 0, ',', '.') : 'prezzo di mercato');
        $companyName = $details['company_name'] ?? (isset($details['company_id']) ? "Azienda #{$details['company_id']}" : 'azioni societarie');

        if ($notif->type === Notification::TYPE_BUY_REQUEST) {
            return "{$senderName} ha inviato una richiesta di acquisto per {$shares} quote di {$companyName} al prezzo di {$price} per quota. Clicca per visualizzare i dettagli e rispondere.";
        }

        if ($notif->type === Notification::TYPE_SELL_PROPOSAL) {
            return "{$senderName} propone in vendita {$shares} quote di {$companyName} al prezzo di {$price} per quota sul mercato. Clicca per esaminare l'offerta.";
        }

        if ($notif->type === Notification::TYPE_HOLDING_PARTNERSHIP) {
            $hName = $details['holding_name'] ?? 'Nuova Holding';
            $cap = isset($details['contributed_capital']) ? ' con una quota di €'.number_format((float) $details['contributed_capital'], 0, ',', '.') : '';

            return "{$senderName} ti ha invitato a costituire la holding '{$hName}'{$cap}. Clicca per esaminare e rispondere.";
        }

        return "Notifica di mercato da {$senderName}. Clicca per visualizzare i dettagli.";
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
