<?php

namespace App\Models;

use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $ticker
 * @property string|null $description
 * @property float $shares_value
 * @property float $share_price
 * @property float $price
 * @property float $rent
 * @property int $risk
 * @property float $inactive_penalty
 * @property float $inactivity_penalty
 * @property int $total_shares
 * @property int $shares_total
 * @property int $available_system_shares
 * @property int $shares_available
 * @property int $available_shares
 * @property int $player_owned_shares
 * @property float $growth_percentage
 * @property float $updated_share_price
 * @property string $formatted_updated_share_price
 * @property string $formatted_share_price
 * @property string $formatted_growth_percentage
 * @property string $formatted_rent
 * @property string|null $owner_type
 * @property int|null $owner_id
 * @property string $owner_name
 * @property array<string, mixed>|list<mixed>|null $share_movements
 * @property array<string, mixed>|list<mixed>|null $growth_history
 * @property array<string, mixed>|null $special_properties
 * @property array<string, mixed>|null $event_rules
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Model|null $owner
 * @property Collection<int, CompanyShare> $companyShares
 */
class Company extends Model
{
    /** @use HasFactory<CompanyFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'companies';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'ticker',
        'description',
        'shares_value',
        'share_price',
        'price',
        'rent',
        'risk',
        'inactive_penalty',
        'inactivity_penalty',
        'total_shares',
        'shares_total',
        'available_system_shares',
        'shares_available',
        'player_owned_shares',
        'growth_percentage',
        'owner_type',
        'owner_id',
        'owner_name',
        'share_movements',
        'growth_history',
        'special_properties',
        'event_rules',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'rent' => 0,
        'risk' => 0,
        'inactive_penalty' => 1.00,
        'total_shares' => 1000,
        'shares_available' => 1000,
        'player_owned_shares' => 0,
        'growth_percentage' => 0,
        'owner_type' => null,
        'owner_id' => null,
        'owner_name' => null,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'shares_value' => 'decimal:2',
            'share_price' => 'decimal:2',
            'price' => 'decimal:2',
            'rent' => 'decimal:2',
            'risk' => 'integer',
            'inactive_penalty' => 'float',
            'total_shares' => 'integer',
            'shares_available' => 'integer',
            'player_owned_shares' => 'integer',
            'growth_percentage' => 'float',
            'owner_id' => 'integer',
            'share_movements' => 'array',
            'growth_history' => 'array',
            'special_properties' => 'array',
            'event_rules' => 'array',
        ];
    }

    /**
     * Polymorphic relationship to owner (Player or Holding).
     *
     * @return MorphTo<Model, $this>
     */
    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return HasMany<CompanyShare, $this>
     */
    public function companyShares(): HasMany
    {
        return $this->hasMany(CompanyShare::class);
    }

    /**
     * Interact with shares_value alias.
     *
     * @return Attribute<float, float>
     */
    protected function sharesValue(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => (float) ($attributes['shares_value'] ?? $attributes['share_price'] ?? $attributes['price'] ?? 100.0),
            set: fn ($value) => [
                'shares_value' => (float) $value,
                'share_price' => (float) $value,
                'price' => (float) $value,
            ],
        );
    }

    /**
     * Interact with share_price alias.
     *
     * @return Attribute<float, float>
     */
    protected function sharePrice(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => (float) ($attributes['share_price'] ?? $attributes['shares_value'] ?? $attributes['price'] ?? 0.0),
            set: fn ($value) => [
                'share_price' => (float) $value,
                'shares_value' => (float) $value,
                'price' => (float) $value,
            ],
        );
    }

    /**
     * Interact with price alias.
     *
     * @return Attribute<float, float>
     */
    protected function price(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => (float) ($attributes['price'] ?? $attributes['shares_value'] ?? $attributes['share_price'] ?? 0.0),
            set: fn ($value) => [
                'share_price' => (float) $value,
                'shares_value' => (float) $value,
                'price' => (float) $value,
            ],
        );
    }

    /**
     * Interact with the inactive_penalty alias.
     *
     * @return Attribute<float, float>
     */
    protected function inactivePenalty(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => (float) ($attributes['inactive_penalty'] ?? 1.0),
            set: fn ($value) => ['inactive_penalty' => (float) $value],
        );
    }

    /**
     * Interact with the inactivityPenalty alias.
     *
     * @return Attribute<float, float>
     */
    protected function inactivityPenalty(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => (float) ($attributes['inactive_penalty'] ?? 1.0),
            set: fn ($value) => ['inactive_penalty' => (float) $value],
        );
    }

    /**
     * Interact with available_system_shares alias.
     *
     * @return Attribute<int, int>
     */
    protected function availableSystemShares(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => (int) ($attributes['shares_available'] ?? 1000),
            set: fn ($value) => ['shares_available' => (int) $value],
        );
    }

    /**
     * Interact with shares_total alias.
     *
     * @return Attribute<int, int>
     */
    protected function sharesTotal(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => (int) ($attributes['total_shares'] ?? 1000),
            set: fn ($value) => ['total_shares' => (int) $value],
        );
    }

    /**
     * Interact with owner_name attribute / fallback to owner relationship.
     *
     * @return Attribute<string, string|null>
     */
    protected function ownerName(): Attribute
    {
        return Attribute::make(
            get: function ($value, array $attributes): string {
                if (! empty($attributes['owner_name'])) {
                    return (string) $attributes['owner_name'];
                }
                if ($this->relationLoaded('owner') && $this->owner !== null) {
                    return (string) $this->owner->getAttribute('name');
                }
                if (! empty($attributes['owner_id'])) {
                    if (! empty($attributes['owner_type'])) {
                        $resolved = $this->owner;
                        if ($resolved !== null) {
                            return (string) $resolved->getAttribute('name');
                        }
                    }
                    $owner = Player::find($attributes['owner_id']);
                    if ($owner instanceof Player) {
                        return $owner->name;
                    }
                    $holding = Holding::find($attributes['owner_id']);
                    if ($holding instanceof Holding) {
                        return $holding->name;
                    }
                }

                return 'Nessuno';
            },
            set: fn ($value) => ['owner_name' => $value],
        );
    }

    /**
     * Get the current share price adjusted for growth percentage.
     *
     * @return Attribute<float, never>
     */
    protected function updatedSharePrice(): Attribute
    {
        return Attribute::make(
            get: function ($value, array $attributes): float {
                $base = (float) ($attributes['shares_value'] ?? $attributes['share_price'] ?? $attributes['price'] ?? 0.0);
                $growth = (float) ($attributes['growth_percentage'] ?? 0.0);

                return round($base * (1 + ($growth / 100)), 2);
            }
        );
    }

    /**
     * Get formatted updated share price.
     *
     * @return Attribute<string, never>
     */
    protected function formattedUpdatedSharePrice(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes): string => '€'.number_format($this->updated_share_price, 0, ',', '.')
        );
    }

    /**
     * Get formatted base share price.
     *
     * @return Attribute<string, never>
     */
    protected function formattedSharePrice(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes): string => '€'.number_format((float) ($attributes['share_price'] ?? 0), 0, ',', '.')
        );
    }

    /**
     * Get formatted growth percentage.
     *
     * @return Attribute<string, never>
     */
    protected function formattedGrowthPercentage(): Attribute
    {
        return Attribute::make(
            get: function ($value, array $attributes): string {
                $growth = (float) ($attributes['growth_percentage'] ?? 0.0);
                $prefix = $growth >= 0 ? '+' : '';

                return $prefix.number_format($growth, 1, ',', '.').'%';
            }
        );
    }

    /**
     * Get available shares count.
     *
     * @return Attribute<int, never>
     */
    protected function availableShares(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes): int => (int) ($attributes['shares_available'] ?? $attributes['available_system_shares'] ?? 1000)
        );
    }

    /**
     * Get formatted rent representation.
     *
     * @return Attribute<string, never>
     */
    protected function formattedRent(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes): string => '€'.number_format((float) ($attributes['rent'] ?? 0), 0, ',', '.')
        );
    }

    /**
     * Get the last 5 share movements of the company (system only, no player names).
     *
     * @return list<array{type: string, description: string, shares: int, price?: string|float, timestamp?: string}>
     */
    public function getRecentShareMovements(): array
    {
        /** @var list<array{type: string, description: string, shares: int, price?: string|float, timestamp?: string}> $items */
        $items = [];

        if (! empty($this->share_movements)) {
            /** @var list<array{type: string, description: string, shares: int, price?: string|float, timestamp?: string}> $items */
            $items = array_values($this->share_movements);
        } elseif (! empty($this->special_properties['share_movements']) && is_array($this->special_properties['share_movements'])) {
            /** @var list<array{type: string, description: string, shares: int, price?: string|float, timestamp?: string}> $items */
            $items = array_values($this->special_properties['share_movements']);
        }

        return array_slice($items, -5);
    }

    /**
     * Get the last 5 growth percentages of the company.
     *
     * @return list<string>
     */
    public function getRecentGrowthPercentages(): array
    {
        /** @var list<string|float|int> $items */
        $items = [];

        if (! empty($this->growth_history)) {
            /** @var list<string|float|int> $items */
            $items = array_values($this->growth_history);
        } elseif (! empty($this->special_properties['growth_history']) && is_array($this->special_properties['growth_history'])) {
            /** @var list<string|float|int> $items */
            $items = array_values($this->special_properties['growth_history']);
        }

        if (empty($items)) {
            return [$this->formatted_growth_percentage];
        }

        $formatted = array_map(function ($val): string {
            if (is_numeric($val)) {
                $f = (float) $val;
                $prefix = $f >= 0 ? '+' : '';

                return $prefix.number_format($f, 1, ',', '.').'%';
            }

            return (string) $val;
        }, $items);

        return array_slice($formatted, -5);
    }
}
