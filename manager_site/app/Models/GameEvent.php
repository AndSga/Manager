<?php

namespace App\Models;

use App\Services\MarketPriceService;
use Database\Factories\GameEventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * App\Models\GameEvent
 *
 * Entity representing a game event based on specs/database.md Table 8 - game_events.
 *
 * Database Attributes:
 *
 * @property int $id
 * @property int|null $game_id
 * @property int $turn_number
 * @property string $title
 * @property string $body
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Relationships:
 * @property Game|null $game
 */
class GameEvent extends Model
{
    /** @use HasFactory<GameEventFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'game_events';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'game_id',
        'turn_number',
        'title',
        'body',
        'category',
        'target_company',
        'price_effect_percentage',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'turn_number' => 1,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'game_id' => 'integer',
            'turn_number' => 'integer',
            'price_effect_percentage' => 'float',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (GameEvent $event): void {
            app(MarketPriceService::class)->applyGameEvent($event);
        });
    }

    /**
     * Game this event belongs to.
     *
     * @return BelongsTo<Game, $this>
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
