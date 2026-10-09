<?php

namespace App\Models;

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
}
