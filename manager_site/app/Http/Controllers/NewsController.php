<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * In-memory / dynamic event registry for mock events when table is not present.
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
     * Display the list of news and events.
     */
    public function index(Request $request): View|Response
    {
        // 1. Fetch active player and verify registration
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        // 2. Extract news / events (last arrived first)
        $events = $this->fetchEvents();

        return response()->view('news', [
            'player' => $activePlayer,
            'events' => $events,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Fetch news events ordered latest first (LIFO).
     *
     * @return list<array{id: int|string, title: string, description: string, category: string, formatted_date: string, timestamp: string}>
     */
    protected function fetchEvents(): array
    {
        /** @var list<array{id: int|string, title: string, description: string, category: string, formatted_date: string, timestamp: string}> $result */
        $result = [];

        // 1. Check if an events or game_events table exists in the database
        if (Schema::hasTable('events')) {
            $dbRows = DB::table('events')->orderBy('id', 'desc')->get();
            foreach ($dbRows as $row) {
                $rowArray = (array) $row;
                $date = isset($rowArray['created_at']) ? Carbon::parse((string) $rowArray['created_at'])->format('d/m/Y H:i') : now()->format('d/m/Y H:i');
                $result[] = [
                    'id' => $rowArray['id'] ?? uniqid(),
                    'title' => (string) ($rowArray['title'] ?? 'Notizia di Mercato'),
                    'description' => (string) ($rowArray['description'] ?? $rowArray['content'] ?? ''),
                    'category' => (string) ($rowArray['category'] ?? 'Notizia'),
                    'formatted_date' => $date,
                    'timestamp' => (string) ($rowArray['created_at'] ?? now()->toDateTimeString()),
                ];
            }
        } elseif (Schema::hasTable('game_events')) {
            $dbRows = DB::table('game_events')->orderBy('id', 'desc')->get();
            foreach ($dbRows as $row) {
                $rowArray = (array) $row;
                $date = isset($rowArray['created_at']) ? Carbon::parse((string) $rowArray['created_at'])->format('d/m/Y H:i') : now()->format('d/m/Y H:i');
                $result[] = [
                    'id' => $rowArray['id'] ?? uniqid(),
                    'title' => (string) ($rowArray['title'] ?? 'Evento di Gioco'),
                    'description' => (string) ($rowArray['narrative'] ?? $rowArray['description'] ?? ''),
                    'category' => (string) ($rowArray['category'] ?? 'Evento'),
                    'formatted_date' => $date,
                    'timestamp' => (string) ($rowArray['created_at'] ?? now()->toDateTimeString()),
                ];
            }
        }

        // 2. Prepend registered dynamic/mock events (latest first)
        foreach (self::$mockEvents as $mock) {
            $date = isset($mock['timestamp']) ? Carbon::parse((string) $mock['timestamp'])->format('d/m/Y H:i') : now()->format('d/m/Y H:i');
            $result[] = [
                'id' => $mock['id'],
                'title' => $mock['title'],
                'description' => $mock['description'],
                'category' => $mock['category'] ?? 'Mercato',
                'formatted_date' => $date,
                'timestamp' => (string) ($mock['timestamp'] ?? now()->toDateTimeString()),
            ];
        }

        // 3. Fallback baseline market events if no events exist yet
        if (empty($result)) {
            $baseline = [
                [
                    'id' => 3,
                    'title' => 'Apertura Nuova Sessione di Mercato Live',
                    'description' => 'I mercati azionari sono aperti. I giocatori possono negoziare quote delle migliori aziende globali, acquisire partecipazioni strategiche o costituire holding con altri soci.',
                    'category' => 'Ufficiale',
                    'formatted_date' => now()->format('d/m/Y H:i'),
                    'timestamp' => now()->toDateTimeString(),
                ],
                [
                    'id' => 2,
                    'title' => 'Top Performance: Settore Tecnologico in Crescita',
                    'description' => 'Le quotazioni delle aziende tecnologiche (Apple, Microsoft, Google) registrano volumi record. Le aziende leader mantengono la quota massima di mercato disponibile.',
                    'category' => 'Mercato',
                    'formatted_date' => now()->subMinutes(15)->format('d/m/Y H:i'),
                    'timestamp' => now()->subMinutes(15)->toDateTimeString(),
                ],
                [
                    'id' => 1,
                    'title' => 'Incentivi per la Costituzione di Holding',
                    'description' => 'La Commissione Finanziaria incentiva la costituzione di società di partecipazione (Holding). Due o più giocatori possono unire i capitali per acquisire il controllo di asset societari.',
                    'category' => 'Regolamento',
                    'formatted_date' => now()->subMinutes(30)->format('d/m/Y H:i'),
                    'timestamp' => now()->subMinutes(30)->toDateTimeString(),
                ],
            ];

            return $baseline;
        }

        // Sort descending by timestamp / id (LIFO)
        usort($result, function ($a, $b) {
            $timeA = strtotime($a['timestamp']) ?: 0;
            $timeB = strtotime($b['timestamp']) ?: 0;
            if ($timeA === $timeB) {
                return ((int) $b['id']) <=> ((int) $a['id']);
            }

            return $timeB <=> $timeA;
        });

        return $result;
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
