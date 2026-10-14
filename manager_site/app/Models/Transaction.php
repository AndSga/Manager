<?php

namespace App\Models;

use Database\Factories\TransactionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * App\Models\Transaction
 *
 * Entity representing a transaction based on specs/database.md Table 10 - transactions.
 *
 * Database Attributes:
 *
 * @property int $id
 * @property int $game_id
 * @property int $turn_number
 * @property string|null $seller_type
 * @property int|null $seller_id
 * @property string|null $buyer_type
 * @property int|null $buyer_id
 * @property int $company_id
 * @property string $shares_price
 * @property int $shares_number
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Accessors:
 * @property-read float $total_amount
 *
 * Relationships:
 * @property Game $game
 * @property Company $company
 * @property Model|null $seller
 * @property Model|null $buyer
 */
class Transaction extends Model
{
    /** @use HasFactory<TransactionFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'transactions';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'game_id',
        'turn_number',
        'seller_type',
        'seller_id',
        'buyer_type',
        'buyer_id',
        'company_id',
        'shares_price',
        'shares_number',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'turn_number' => 1,
        'shares_number' => 1,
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
            'company_id' => 'integer',
            'shares_price' => 'decimal:2',
            'shares_number' => 'integer',
        ];
    }

    /**
     * Game this transaction belongs to.
     *
     * @return BelongsTo<Game, $this>
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Company whose shares are transacted.
     *
     * @return BelongsTo<Company, $this>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Seller of the shares (Player, Holding, or null for system).
     *
     * @return MorphTo<Model, $this>
     */
    public function seller(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Buyer of the shares (Player, Holding, or null for system).
     *
     * @return MorphTo<Model, $this>
     */
    public function buyer(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Normalize seller_type to morph class alias if a FQCN is provided.
     */
    public function setSellerTypeAttribute(mixed $value): void
    {
        if (is_string($value) && class_exists($value)) {
            $this->attributes['seller_type'] = (new $value)->getMorphClass();
        } else {
            $this->attributes['seller_type'] = $value;
        }
    }

    /**
     * Normalize buyer_type to morph class alias if a FQCN is provided.
     */
    public function setBuyerTypeAttribute(mixed $value): void
    {
        if (is_string($value) && class_exists($value)) {
            $this->attributes['buyer_type'] = (new $value)->getMorphClass();
        } else {
            $this->attributes['buyer_type'] = $value;
        }
    }

    /**
     * Total transaction amount (shares_price * shares_number).
     */
    public function getTotalAmountAttribute(): float
    {
        return (float) $this->shares_price * $this->shares_number;
    }

    /**
     * Check if the seller is the system (null seller).
     */
    public function isSoldBySystem(): bool
    {
        return $this->seller_id === null;
    }

    /**
     * Check if the buyer is the system (null buyer).
     */
    public function isBoughtBySystem(): bool
    {
        return $this->buyer_id === null;
    }
}
