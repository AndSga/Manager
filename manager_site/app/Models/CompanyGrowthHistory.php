<?php

namespace App\Models;

use Database\Factories\CompanyGrowthHistoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * App\Models\CompanyGrowthHistory
 *
 * Entity representing company growth history based on specs/database.md Table 7 - company_growth_history.
 *
 * Database Attributes:
 *
 * @property int $id
 * @property int $company_id
 * @property float $growth_percentage
 * @property float $price_after_growth
 * @property int $turn_number
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Accessors:
 * @property-read string $formatted_growth_percentage
 * @property-read string $formatted_price_after_growth
 *
 * Relationships:
 * @property-read Company $company
 */
class CompanyGrowthHistory extends Model
{
    /** @use HasFactory<CompanyGrowthHistoryFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'company_growth_history';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'company_id',
        'growth_percentage',
        'price_after_growth',
        'turn_number',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'company_id' => 'integer',
            'growth_percentage' => 'float',
            'price_after_growth' => 'decimal:2',
            'turn_number' => 'integer',
        ];
    }

    /**
     * Company this growth record belongs to.
     *
     * @return BelongsTo<Company, $this>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get formatted growth percentage string (e.g. +2.5% or -1.0%).
     */
    public function getFormattedGrowthPercentageAttribute(): string
    {
        $prefix = $this->growth_percentage > 0 ? '+' : '';

        return $prefix.number_format($this->growth_percentage, 1, ',', '.').'%';
    }

    /**
     * Get formatted price after growth (e.g. €2.490).
     */
    public function getFormattedPriceAfterGrowthAttribute(): string
    {
        return '€'.number_format((float) $this->price_after_growth, 0, ',', '.');
    }

    /**
     * Scope query to latest turns ordered descending.
     *
     * @param  Builder<CompanyGrowthHistory>  $query
     * @return Builder<CompanyGrowthHistory>
     */
    public function scopeLatestTurns(Builder $query, int $limit = 5): Builder
    {
        return $query->orderBy('turn_number', 'desc')->take($limit);
    }
}
