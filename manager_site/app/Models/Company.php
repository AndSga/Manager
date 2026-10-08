<?php

namespace App\Models;

use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $ticker
 * @property string|null $description
 * @property float $share_price
 * @property float $price
 * @property float $rent
 * @property int $risk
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
 * @property int|null $owner_id
 * @property array<string, mixed>|null $special_properties
 * @property array<string, mixed>|null $event_rules
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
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
        'share_price',
        'price',
        'rent',
        'risk',
        'inactivity_penalty',
        'total_shares',
        'shares_total',
        'available_system_shares',
        'shares_available',
        'player_owned_shares',
        'growth_percentage',
        'owner_id',
        'special_properties',
        'event_rules',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'share_price' => 0,
        'price' => 0,
        'rent' => 0,
        'risk' => 0,
        'inactivity_penalty' => 0,
        'total_shares' => 1000,
        'shares_available' => 1000,
        'player_owned_shares' => 0,
        'growth_percentage' => 0,
        'owner_id' => null,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'share_price' => 'decimal:2',
            'price' => 'decimal:2',
            'rent' => 'decimal:2',
            'risk' => 'integer',
            'inactivity_penalty' => 'float',
            'total_shares' => 'integer',
            'shares_available' => 'integer',
            'player_owned_shares' => 'integer',
            'growth_percentage' => 'float',
            'owner_id' => 'integer',
            'special_properties' => 'array',
            'event_rules' => 'array',
        ];
    }

    /**
     * Interact with the inactivityPenalty alias.
     *
     * @return Attribute<float, float>
     */
    protected function inactivityPenalty(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => (float) ($attributes['inactivity_penalty'] ?? 0.0),
            set: fn ($value) => ['inactivity_penalty' => (float) $value],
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
     * Get the current share price adjusted for growth percentage.
     *
     * @return Attribute<float, never>
     */
    protected function updatedSharePrice(): Attribute
    {
        return Attribute::make(
            get: function ($value, array $attributes): float {
                $base = (float) ($attributes['share_price'] ?? $attributes['price'] ?? 0.0);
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
}
