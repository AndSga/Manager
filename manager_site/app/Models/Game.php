<?php

namespace App\Models;

use Database\Factories\GameFactory;
use Database\Seeders\CompanySeeder;
use Database\Seeders\NovaSeeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $status
 * @property int $current_turn
 * @property string $current_phase
 * @property int $code
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Collection<int, Player> $players
 * @property Collection<int, Holding> $holdings
 * @property Collection<int, Company> $companies
 * @property Collection<int, GameEvent> $gameEvents
 * @property Collection<int, Notification> $notifications
 * @property Collection<int, Transaction> $transactions
 */
class Game extends Model
{
    /** @use HasFactory<GameFactory> */
    use HasFactory;

    protected $table = 'games';

    protected $fillable = [
        'name',
        'status',
        'current_turn',
        'current_phase',
        'code',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'LOBBY',
        'current_turn' => 1,
        'current_phase' => 'TURN_OPEN',
    ];

    protected function casts(): array
    {
        return [
            'current_turn' => 'integer',
            'code' => 'integer',
        ];
    }

    /**
     * Seed the per-game company rows as soon as a new game is created.
     */
    protected static function booted(): void
    {
        static::created(function (Game $game) {
            CompanySeeder::seedForGame($game);
            NovaSeeder::seedForGame($game);
        });
    }

    /**
     * @return HasMany<Player, $this>
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    /**
     * @return HasMany<Holding, $this>
     */
    public function holdings(): HasMany
    {
        return $this->hasMany(Holding::class);
    }

    /**
     * @return HasMany<GameEvent, $this>
     */
    public function gameEvents(): HasMany
    {
        return $this->hasMany(GameEvent::class);
    }

    /**
     * Companies belonging to this game (one copy per game).
     *
     * @return HasMany<Company, $this>
     */
    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }

    /**
     * @return HasMany<Notification, $this>
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * @return HasMany<Transaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function novaToken(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(NovaToken::class);
    }
}
