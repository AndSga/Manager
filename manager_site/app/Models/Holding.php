<?php

namespace App\Models;

use Database\Factories\HoldingFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

/**
 * App\Models\Holding
 *
 * Entity representing a holding based on specs/database.md Table 3 - holdings.
 *
 * Database Attributes:
 *
 * @property int $id
 * @property int|null $game_id
 * @property string $name
 * @property float $capital
 * @property int $nova_tokens
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Relationships:
 * @property Game|null $game
 * @property Collection<int, HoldingMember> $holdingMembers
 * @property Collection<int, Player> $members
 * @property Collection<int, CompanyShare> $companyShares
 * @property Collection<int, Company> $ownedCompanies
 * @property Collection<int, Notification> $sentNotifications
 * @property Collection<int, Notification> $receivedNotifications
 * @property Collection<int, Transaction> $sellerTransactions
 * @property Collection<int, Transaction> $buyerTransactions
 */
class Holding extends Model
{
    /** @use HasFactory<HoldingFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'holdings';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'game_id',
        'name',
        'capital',
        'nova_tokens',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'capital' => 1250000.00,
        'nova_tokens' => 0,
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
            'capital' => 'decimal:2',
            'nova_tokens' => 'integer',
        ];
    }

    /**
     * Game this holding belongs to.
     *
     * @return BelongsTo<Game, $this>
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Memberships records for this holding.
     *
     * @return HasMany<HoldingMember, $this>
     */
    public function holdingMembers(): HasMany
    {
        return $this->hasMany(HoldingMember::class);
    }

    /**
     * Players who are members/partners in this holding.
     *
     * @return BelongsToMany<Player, $this>
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Player::class, 'holding_members')
            ->withPivot(['capital_supplied', 'own_percentage'])
            ->withTimestamps();
    }

    /**
     * Company shares owned by this holding.
     *
     * @return HasMany<CompanyShare, $this>
     */
    public function companyShares(): HasMany
    {
        return $this->hasMany(CompanyShare::class, 'holding_id');
    }

    /**
     * Companies owned by this holding (polymorphic owner).
     *
     * @return MorphMany<Company, $this>
     */
    public function ownedCompanies(): MorphMany
    {
        return $this->morphMany(Company::class, 'owner');
    }

    /**
     * Notifications sent by this holding.
     *
     * @return MorphMany<Notification, $this>
     */
    public function sentNotifications(): MorphMany
    {
        return $this->morphMany(Notification::class, 'sender');
    }

    /**
     * Notifications received by this holding.
     *
     * @return MorphMany<Notification, $this>
     */
    public function receivedNotifications(): MorphMany
    {
        return $this->morphMany(Notification::class, 'receiver');
    }

    /**
     * Transactions where this holding is the seller.
     *
     * @return MorphMany<Transaction, $this>
     */
    public function sellerTransactions(): MorphMany
    {
        return $this->morphMany(Transaction::class, 'seller');
    }

    /**
     * Transactions where this holding is the buyer.
     *
     * @return MorphMany<Transaction, $this>
     */
    public function buyerTransactions(): MorphMany
    {
        return $this->morphMany(Transaction::class, 'buyer');
    }
}
