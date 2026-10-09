<?php

namespace App\Models;

use Database\Factories\PlayerFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

/**
 * @property int $id
 * @property int|null $game_id
 * @property string $name
 * @property int|float $capital
 * @property int $shares_count
 * @property int $society_hold
 * @property int $NOVA_tokens
 * @property int $nova_tokens
 * @property string|null $current_phase
 * @property int|null $code
 * @property int|null $holding_shares
 * @property int|null $holding_capital
 * @property array<string, mixed>|list<mixed>|null $movements
 * @property array<string, mixed>|list<mixed>|null $shares_portfolio
 * @property array<string, mixed>|list<mixed>|null $holdings
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Game|null $game
 * @property Collection<int, HoldingMember> $holdingMembers
 * @property Collection<int, Holding> $memberHoldings
 * @property Collection<int, CompanyShare> $companyShares
 */
class Player extends Model
{
    /** @use HasFactory<PlayerFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'players';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'game_id',
        'name',
        'capital',
        'shares_count',
        'society_hold',
        'NOVA_tokens',
        'nova_tokens',
        'current_phase',
        'code',
        'movements',
        'shares_portfolio',
        'holdings',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'capital' => 1250000,
        'shares_count' => 0,
        'society_hold' => 0,
        'nova_tokens' => 0,
        'current_phase' => 'TURN_OPEN',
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
            'capital' => 'integer',
            'shares_count' => 'integer',
            'society_hold' => 'integer',
            'nova_tokens' => 'integer',
            'code' => 'integer',
            'movements' => 'array',
            'shares_portfolio' => 'array',
            'holdings' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Game, $this>
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * @return HasMany<HoldingMember, $this>
     */
    public function holdingMembers(): HasMany
    {
        return $this->hasMany(HoldingMember::class);
    }

    /**
     * @return BelongsToMany<Holding, $this>
     */
    public function memberHoldings(): BelongsToMany
    {
        return $this->belongsToMany(Holding::class, 'holding_members')->withPivot(['capital_supplied', 'own_percentage'])->withTimestamps();
    }

    /**
     * @return BelongsToMany<Holding, $this>
     */
    public function holdings(): BelongsToMany
    {
        return $this->memberHoldings();
    }

    /**
     * @return HasMany<CompanyShare, $this>
     */
    public function companyShares(): HasMany
    {
        return $this->hasMany(CompanyShare::class);
    }

    /**
     * Interact with the NOVA_tokens attribute via snake_case alias.
     *
     * @return Attribute<int, int>
     */
    protected function novaTokens(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => (int) ($attributes['nova_tokens'] ?? $attributes['NOVA_tokens'] ?? 0),
            set: fn ($value) => ['nova_tokens' => (int) $value],
        );
    }

    /**
     * Get formatted capital representation (e.g. €1.250.000).
     */
    public function getFormattedCapitalAttribute(): string
    {
        return '€'.number_format($this->capital, 0, ',', '.');
    }

    /**
     * Get the last 10 movements of the player.
     *
     * @return list<array{description?: string, type?: string, amount?: string|int|float, shares?: int, date?: string, timestamp?: string}>
     */
    public function getRecentMovements(): array
    {
        /** @var list<array{description?: string, type?: string, amount?: string|int|float, shares?: int, date?: string, timestamp?: string}> $items */
        $items = [];

        if (! empty($this->movements)) {
            /** @var list<array{description?: string, type?: string, amount?: string|int|float, shares?: int, date?: string, timestamp?: string}> $items */
            $items = array_values($this->movements);
        }

        return array_slice($items, -10);
    }

    /**
     * Get the companies owned by this player.
     *
     * @return Collection<int, Company>
     */
    public function getOwnedCompanies(): Collection
    {
        return Company::where('owner_id', $this->id)
            ->get();
    }

    /**
     * Get the shares owned for each company with growth percentage.
     *
     * @return list<array{company_id: int, company_name: string, ticker: string, shares: int, share_value: string, growth_percentage: string}>
     */
    public function getPortfolioShares(): array
    {
        /** @var list<array{company_id: int, company_name: string, ticker: string, shares: int, share_value: string, growth_percentage: string}> $result */
        $result = [];

        // 1. From shares_portfolio JSON field if populated
        if (! empty($this->shares_portfolio)) {
            foreach ($this->shares_portfolio as $item) {
                $company = null;
                if (isset($item['company_id'])) {
                    $company = Company::find($item['company_id']);
                } elseif (isset($item['ticker'])) {
                    $company = Company::where('ticker', $item['ticker'])->first();
                } elseif (isset($item['company_name'])) {
                    $company = Company::where('name', $item['company_name'])->first();
                } elseif (isset($item['company'])) {
                    $company = Company::where('name', $item['company'])->first();
                }

                $shares = (int) ($item['shares'] ?? $item['shares_count'] ?? 0);

                if ($company instanceof Company) {
                    if ($shares > 0) {
                        $result[] = [
                            'company_id' => $company->id,
                            'company_name' => $company->name,
                            'ticker' => $company->ticker,
                            'shares' => $shares,
                            'share_value' => $company->formatted_updated_share_price,
                            'growth_percentage' => $company->formatted_growth_percentage,
                        ];
                    }
                } elseif ($shares > 0) {
                    $result[] = [
                        'company_id' => (int) ($item['company_id'] ?? 0),
                        'company_name' => (string) ($item['company_name'] ?? $item['company'] ?? 'Azienda'),
                        'ticker' => (string) ($item['ticker'] ?? 'N/A'),
                        'shares' => $shares,
                        'share_value' => (string) ($item['share_value'] ?? '€0'),
                        'growth_percentage' => (string) ($item['growth_percentage'] ?? '+0,0%'),
                    ];
                }
            }
        }

        // 2. Also include companies owned by player if they have owned shares
        $owned = $this->getOwnedCompanies();
        foreach ($owned as $company) {
            $alreadyIncluded = false;
            foreach ($result as $existing) {
                if ($existing['company_id'] === $company->id) {
                    $alreadyIncluded = true;
                    break;
                }
            }

            if (! $alreadyIncluded) {
                $shares = $company->player_owned_shares > 0 ? $company->player_owned_shares : ($this->shares_count > 0 ? $this->shares_count : 501);
                $result[] = [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'ticker' => $company->ticker,
                    'shares' => $shares,
                    'share_value' => $company->formatted_updated_share_price,
                    'growth_percentage' => $company->formatted_growth_percentage,
                ];
            }
        }

        return $result;
    }

    /**
     * Get the list of holding names of which the player is a partner.
     *
     * @return list<string>
     */
    public function getHoldingNames(): array
    {
        /** @var array<mixed>|null $rawHoldings */
        $rawHoldings = $this->getAttribute('holdings');

        if (! empty($rawHoldings)) {
            $names = [];
            foreach ($rawHoldings as $holding) {
                if (is_string($holding) && trim($holding) !== '') {
                    $names[] = trim($holding);
                } elseif (is_array($holding) && isset($holding['name']) && is_string($holding['name']) && trim($holding['name']) !== '') {
                    $names[] = trim($holding['name']);
                }
            }
            if (! empty($names)) {
                return $names;
            }
        }

        if (class_exists(HoldingMember::class) && Schema::hasTable('holding_members') && $this->exists) {
            /** @var list<string> $memberHoldingNames */
            $memberHoldingNames = array_values(array_map('strval', $this->memberHoldings()->pluck('holdings.name')->all()));
            if (! empty($memberHoldingNames)) {
                return $memberHoldingNames;
            }
        }

        if ($this->society_hold > 0) {
            $generated = [];
            for ($i = 1; $i <= $this->society_hold; $i++) {
                $generated[] = $this->society_hold === 1
                    ? 'Holding '.$this->name
                    : 'Holding '.$this->name.' #'.$i;
            }

            return $generated;
        }

        return [];
    }

    /**
     * Extract detailed holding information for holdings where the player is a partner.
     *
     * @return list<array{id: int|string, name: string, capital: int|float, formatted_capital: string, partners_name: string, total_shares: int, total_nova_tokens: int}>
     */
    public function getHoldingsDetails(): array
    {
        /** @var list<array{id: int|string, name: string, capital: int|float, formatted_capital: string, partners_name: string, total_shares: int, total_nova_tokens: int}> $result */
        $result = [];

        /** @var array<mixed>|null $rawHoldings */
        $rawHoldings = $this->getAttribute('holdings');

        // 1. From JSON holdings field if populated on player
        if (! empty($rawHoldings)) {
            $counter = 0;
            foreach ($rawHoldings as $item) {
                $counter++;
                if (is_array($item)) {
                    $cap = (int) ($item['capital'] ?? 2000000);
                    $partners = $item['partners_name'] ?? $item['partners'] ?? $this->name;
                    $partnersStr = is_array($partners) ? implode(', ', $partners) : (string) $partners;

                    $result[] = [
                        'id' => $item['id'] ?? $counter,
                        'name' => (string) ($item['name'] ?? ('Holding #'.$counter)),
                        'capital' => $cap,
                        'formatted_capital' => '€'.number_format($cap, 0, ',', '.'),
                        'partners_name' => $partnersStr,
                        'total_shares' => (int) ($item['total_shares'] ?? $item['shares_owned'] ?? 0),
                        'total_nova_tokens' => (int) ($item['total_nova_tokens'] ?? $item['nova_tokens'] ?? 0),
                    ];
                } elseif (is_string($item)) {
                    $cap = 2000000;
                    $result[] = [
                        'id' => $counter,
                        'name' => $item,
                        'capital' => $cap,
                        'formatted_capital' => '€'.number_format($cap, 0, ',', '.'),
                        'partners_name' => $this->name,
                        'total_shares' => 100,
                        'total_nova_tokens' => 10,
                    ];
                }
            }
        }

        // 2. From Holding model or holding_members pivot if table exists
        if (class_exists(Holding::class) && Schema::hasTable('holdings')) {
            $dbHoldings = collect();

            if (class_exists(HoldingMember::class) && Schema::hasTable('holding_members') && $this->exists) {
                $dbHoldings = $this->memberHoldings()->get();
            }

            if ($dbHoldings->isEmpty()) {
                $dbHoldings = Holding::all()->filter(function (Holding $h): bool {
                    return $h->hasPartner($this);
                });
            }

            foreach ($dbHoldings as $h) {
                $exists = false;
                foreach ($result as $r) {
                    if ($r['name'] === $h->name || (string) $r['id'] === (string) $h->id) {
                        $exists = true;
                        break;
                    }
                }
                if (! $exists) {
                    $cap = (int) $h->capital;
                    $result[] = [
                        'id' => $h->id,
                        'name' => $h->name,
                        'capital' => $cap,
                        'formatted_capital' => '€'.number_format($cap, 0, ',', '.'),
                        'partners_name' => $h->partners_formatted ?? $this->name,
                        'total_shares' => (int) ($h->total_shares ?? 0),
                        'total_nova_tokens' => (int) ($h->total_nova_tokens ?? 0),
                    ];
                }
            }
        }

        // 3. Fallback: if society_hold > 0 and no holdings found yet
        if (empty($result) && $this->society_hold > 0) {
            for ($i = 1; $i <= $this->society_hold; $i++) {
                $cap = (int) ($this->holding_capital ?? 2500000);
                $name = $this->society_hold === 1 ? 'Holding '.$this->name : 'Holding '.$this->name.' #'.$i;
                $result[] = [
                    'id' => $i,
                    'name' => $name,
                    'capital' => $cap,
                    'formatted_capital' => '€'.number_format($cap, 0, ',', '.'),
                    'partners_name' => $this->name,
                    'total_shares' => (int) ($this->holding_shares ?? $this->shares_count),
                    'total_nova_tokens' => 20,
                ];
            }
        }

        return $result;
    }
}
