<?php

namespace App\Models;

use Database\Factories\NotificationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * App\Models\Notification
 *
 * Entity representing a notification based on specs/database.md Table 9 - notifications.
 *
 * Database Attributes:
 *
 * @property int $id
 * @property int|null $game_id
 * @property int $turn_number
 * @property string $type
 * @property string $sender_type
 * @property int $sender_id
 * @property string|null $receiver_type
 * @property int|null $receiver_id
 * @property string $status
 * @property string $title
 * @property array<string, mixed> $details
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Relationships:
 * @property Game|null $game
 * @property Model|null $sender
 * @property Model|null $receiver
 */
class Notification extends Model
{
    /** @use HasFactory<NotificationFactory> */
    use HasFactory;

    public const TYPE_BUY_REQUEST = 'BUY_REQUEST';

    public const TYPE_SELL_PROPOSAL = 'SELL_PROPOSAL';

    public const TYPE_HOLDING_PARTNERSHIP = 'HOLDING_PARTNERSHIP';

    public const STATUS_PENDING = 'PENDING';

    public const STATUS_ACCEPTED = 'ACCEPTED';

    public const STATUS_REJECTED = 'REJECTED';

    public const STATUS_CANCELLED = 'CANCELLED';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'notifications';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'game_id',
        'turn_number',
        'type',
        'sender_type',
        'sender_id',
        'receiver_type',
        'receiver_id',
        'status',
        'title',
        'details',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'turn_number' => 1,
        'status' => self::STATUS_PENDING,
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
            'details' => 'array',
        ];
    }

    /**
     * Game this notification belongs to.
     *
     * @return BelongsTo<Game, $this>
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Sender of the notification (Player or Holding).
     *
     * @return MorphTo<Model, $this>
     */
    public function sender(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Receiver of the notification (Player or Holding, nullable for broadcast).
     *
     * @return MorphTo<Model, $this>
     */
    public function receiver(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Normalize sender_type to morph class alias if a FQCN is provided.
     */
    public function setSenderTypeAttribute(mixed $value): void
    {
        if (is_string($value) && class_exists($value)) {
            $this->attributes['sender_type'] = (new $value)->getMorphClass();
        } else {
            $this->attributes['sender_type'] = $value;
        }
    }

    /**
     * Normalize receiver_type to morph class alias if a FQCN is provided.
     */
    public function setReceiverTypeAttribute(mixed $value): void
    {
        if (is_string($value) && class_exists($value)) {
            $this->attributes['receiver_type'] = (new $value)->getMorphClass();
        } else {
            $this->attributes['receiver_type'] = $value;
        }
    }
}
