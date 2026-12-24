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
 * @property string|null $asset_type
 * @property int|null $asset_id
 * @property float|null $price
 * @property int $quantity
 * @property bool $is_nova
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Accessors:
 * @property-read float $total_amount
 *
 * Relationships:
 * @property Game $game
 * @property Company|NovaToken|null $asset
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
        'asset_type',
        'asset_id',
        'price',
        'quantity',
        'is_nova',
        'company_id',
        'nova_token_id',
        'shares_price',
        'shares_number',
        'nova_price',
        'nova_number',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'turn_number' => 1,
        'quantity' => 1,
        'is_nova' => false,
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
            'asset_id' => 'integer',
            'price' => 'decimal:2',
            'quantity' => 'integer',
            'is_nova' => 'boolean',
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
    public function asset(): MorphTo
    {
        return $this->morphTo();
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

    public function setAssetTypeAttribute(mixed $value): void
    {
        if (is_string($value) && class_exists($value)) {
            $this->attributes['asset_type'] = (new $value)->getMorphClass();
        } else {
            $this->attributes['asset_type'] = $value;
        }
    }

    public function setCompanyIdAttribute(mixed $value): void
    {
        $this->attributes['asset_type'] = (new Company)->getMorphClass();
        $this->attributes['asset_id'] = $value;
        $this->attributes['is_nova'] = false;
    }

    public function setNovaTokenIdAttribute(mixed $value): void
    {
        $this->attributes['asset_type'] = (new NovaToken)->getMorphClass();
        $this->attributes['asset_id'] = $value;
        $this->attributes['is_nova'] = true;
    }

    public function setSharesPriceAttribute(mixed $value): void
    {
        $this->attributes['price'] = $value;
    }

    public function setSharesNumberAttribute(mixed $value): void
    {
        $this->attributes['quantity'] = $value;
    }

    public function setNovaPriceAttribute(mixed $value): void
    {
        $this->attributes['price'] = $value;
    }

    public function setNovaNumberAttribute(mixed $value): void
    {
        $this->attributes['quantity'] = $value;
        $this->attributes['is_nova'] = true;
    }

    public function getCompanyIdAttribute(): ?int
    {
        return ! (bool) ($this->is_nova ?? false) ? $this->asset_id : null;
    }

    public function getNovaTokenIdAttribute(): ?int
    {
        return (bool) ($this->is_nova ?? false) ? $this->asset_id : null;
    }

    public function getSharesPriceAttribute(): mixed
    {
        return $this->price;
    }

    public function getSharesNumberAttribute(): mixed
    {
        return $this->quantity;
    }

    public function getNovaPriceAttribute(): mixed
    {
        return $this->is_nova ? $this->price : null;
    }

    public function getNovaNumberAttribute(): mixed
    {
        return $this->is_nova ? $this->quantity : null;
    }

    public function getCompanyAttribute(): ?Company
    {
        if ($this->is_nova) {
            return null;
        }

        return $this->asset instanceof Company ? $this->asset : Company::find($this->asset_id);
    }

    public function getNovaTokenAttribute(): ?NovaToken
    {
        if (! $this->is_nova) {
            return null;
        }

        return $this->asset instanceof NovaToken ? $this->asset : NovaToken::find($this->asset_id);
    }

    /**
     * Total transaction amount (price * quantity).
     */
    public function getTotalAmountAttribute(): float
    {
        return (float) $this->price * $this->quantity;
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
