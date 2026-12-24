<?php

namespace App\Models;

use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

/**
 * App\Models\Company
 *
 * Entity representing a company based on specs/database.md Table 5 - companies.
 *
 * Database Attributes:
 *
 * @property int $id
 * @property int|null $game_id
 * @property string $name
 * @property string $ticker
 * @property string $description
 * @property int $total_shares
 * @property float $shares_value
 * @property float $rent
 * @property float $inactive_penalty
 * @property int $risk
 * @property string|null $owner_type
 * @property int|null $owner_id
 * @property int $available_system_shares
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Relationships:
 * @property Game|null $game
 * @property Model|null $owner
 * @property Collection<int, CompanyShare> $companyShares
 * @property Collection<int, CompanyGrowthHistory> $growthHistories
 * @property Collection<int, Transaction> $transactions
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
        'game_id',
        'name',
        'ticker',
        'description',
        'total_shares',
        'shares_value',
        'rent',
        'inactive_penalty',
        'risk',
        'owner_type',
        'owner_id',
        'available_system_shares',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'total_shares' => 1000,
        'shares_value' => 100.00,
        'rent' => 0.0,
        'inactive_penalty' => 1.00,
        'risk' => 0,
        'owner_type' => null,
        'owner_id' => null,
        'available_system_shares' => 1000,
    ];

    protected static function booted(): void
    {
        static::deleting(function (Company $company) {
            Transaction::query()
                ->where('asset_type', $company->getMorphClass())
                ->where('asset_id', $company->id)
                ->delete();
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'game_id' => 'integer',
            'total_shares' => 'integer',
            'shares_value' => 'decimal:2',
            'rent' => 'decimal:2',
            'inactive_penalty' => 'float',
            'risk' => 'integer',
            'owner_id' => 'integer',
            'available_system_shares' => 'integer',
        ];
    }

    /**
     * Game this company belongs to.
     *
     * @return BelongsTo<Game, $this>
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Scope the query to the companies belonging to the given game.
     *
     * A null game id targets the legacy/global companies (no game assigned).
     *
     * @param  Builder<Company>  $query
     * @return Builder<Company>
     */
    public function scopeForGame(Builder $query, ?int $gameId): Builder
    {
        if ($gameId === null) {
            return $query->whereNull('game_id');
        }

        return $query->where('game_id', $gameId);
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
     * Company shares owned by players or holdings.
     *
     * @return HasMany<CompanyShare, $this>
     */
    public function companyShares(): HasMany
    {
        return $this->hasMany(CompanyShare::class);
    }

    /**
     * History of the growth of this company.
     *
     * @return HasMany<CompanyGrowthHistory, $this>
     */
    public function growthHistories(): HasMany
    {
        return $this->hasMany(CompanyGrowthHistory::class);
    }

    /**
     * Transactions involving shares of this company.
     *
     * @return HasMany<Transaction, $this>
     */
    public function transactions(): MorphMany
    {
        return $this->morphMany(Transaction::class, 'asset');
    }
}
