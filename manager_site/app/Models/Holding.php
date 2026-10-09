<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property int $capital
 * @property int $total_shares
 * @property int $total_nova_tokens
 * @property array<string, mixed>|list<mixed>|null $partners
 * @property string|null $partners_name
 * @property array<string, mixed>|list<mixed>|null $companies
 * @property array<string, mixed>|list<mixed>|null $movements
 * @property string $formatted_capital
 * @property string $partners_formatted
 */
class Holding extends Model
{
    protected $table = 'holdings';

    protected $fillable = [
        'game_id',
        'name',
        'capital',
        'nova_tokens',
        'current_phase',
        'code',
        'total_shares',
        'total_nova_tokens',
        'partners',
        'partners_name',
        'companies',
        'movements',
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
            'nova_tokens' => 'integer',
            'code' => 'integer',
            'total_shares' => 'integer',
            'total_nova_tokens' => 'integer',
            'partners' => 'array',
            'companies' => 'array',
            'movements' => 'array',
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
     * @return BelongsToMany<Player, $this>
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Player::class, 'holding_members')->withPivot(['capital_supplied', 'own_percentage'])->withTimestamps();
    }

    /**
     * @return HasMany<CompanyShare, $this>
     */
    public function companyShares(): HasMany
    {
        return $this->hasMany(CompanyShare::class);
    }

    public function getFormattedCapitalAttribute(): string
    {
        return '€'.number_format($this->capital, 0, ',', '.');
    }

    public function getPartnersFormattedAttribute(): string
    {
        if (! empty($this->partners_name)) {
            return $this->partners_name;
        }

        if (! empty($this->partners)) {
            return implode(', ', $this->partners);
        }

        return 'N/A';
    }

    public function hasPartner(Player $player): bool
    {
        if (! empty($this->partners_name) && str_contains($this->partners_name, $player->name)) {
            return true;
        }

        if (! empty($this->partners)) {
            return in_array($player->name, $this->partners, true)
                || in_array($player->id, $this->partners, true)
                || in_array((string) $player->id, $this->partners, true);
        }

        return false;
    }

    /**
     * Get the last 10 movements of the holding.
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
     * Get the companies owned by this holding.
     *
     * @return Collection<int, Company>
     */
    public function getOwnedCompanies(): Collection
    {
        return Company::where(function ($query) {
            $query->where('owner_type', 'HOLDING')
                ->where('owner_id', $this->id);
        })->orWhere(function ($query) {
            $query->whereNull('owner_type')
                ->where('owner_name', $this->name);
        })->get();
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

        // 1. From company_shares relational table if records exist
        if ($this->exists) {
            $sharesRecords = $this->companyShares()->with('company')->get();
            foreach ($sharesRecords as $record) {
                $company = $record->company;
                if ($company instanceof Company && $record->quantity > 0) {
                    $result[] = [
                        'company_id' => $company->id,
                        'company_name' => $company->name,
                        'ticker' => $company->ticker,
                        'shares' => $record->quantity,
                        'share_value' => $company->formatted_updated_share_price,
                        'growth_percentage' => $company->formatted_growth_percentage,
                    ];
                }
            }
        }

        // 2. From companies JSON field if populated
        if (! empty($this->companies)) {
            foreach ($this->companies as $item) {
                if (is_array($item)) {
                    $company = null;
                    if (isset($item['company_id'])) {
                        $company = Company::find($item['company_id']);
                    } elseif (isset($item['ticker'])) {
                        $company = Company::where('ticker', $item['ticker'])->first();
                    } elseif (isset($item['company_name'])) {
                        $company = Company::where('name', $item['company_name'])->first();
                    }

                    $shares = (int) ($item['shares'] ?? $item['quantity'] ?? 0);

                    $alreadyIncluded = false;
                    foreach ($result as &$existing) {
                        if (
                            ($company instanceof Company && $existing['company_id'] === $company->id)
                            || ($existing['ticker'] === ($item['ticker'] ?? ''))
                            || ($existing['company_name'] === ($item['company_name'] ?? ''))
                        ) {
                            $alreadyIncluded = true;
                            if ($shares > 0) {
                                $existing['shares'] = $shares;
                            }
                            break;
                        }
                    }
                    unset($existing);

                    if (! $alreadyIncluded && $shares > 0) {
                        if ($company instanceof Company) {
                            $result[] = [
                                'company_id' => $company->id,
                                'company_name' => $company->name,
                                'ticker' => $company->ticker,
                                'shares' => $shares,
                                'share_value' => $company->formatted_updated_share_price,
                                'growth_percentage' => $company->formatted_growth_percentage,
                            ];
                        } else {
                            $result[] = [
                                'company_id' => (int) ($item['company_id'] ?? 0),
                                'company_name' => (string) ($item['company_name'] ?? $item['name'] ?? 'Azienda'),
                                'ticker' => (string) ($item['ticker'] ?? 'N/A'),
                                'shares' => $shares,
                                'share_value' => (string) ($item['share_value'] ?? '€0'),
                                'growth_percentage' => (string) ($item['growth_percentage'] ?? '+0,0%'),
                            ];
                        }
                    }
                }
            }
        }

        // 3. From owned companies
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
                $shares = $company->player_owned_shares > 0 ? $company->player_owned_shares : 501;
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
}
