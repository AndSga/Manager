<?php

namespace App\Models;

use Database\Factories\PlayerFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property int $capital
 * @property int $shares_count
 * @property int $society_hold
 * @property int $NOVA_tokens
 * @property int $nova_tokens
 * @property int|null $holding_shares
 * @property int|null $holding_capital
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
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
        'name',
        'capital',
        'shares_count',
        'society_hold',
        'NOVA_tokens',
        'nova_tokens',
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
        'NOVA_tokens' => 0,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'capital' => 'integer',
            'shares_count' => 'integer',
            'society_hold' => 'integer',
            'NOVA_tokens' => 'integer',
        ];
    }

    /**
     * Interact with the NOVA_tokens attribute via snake_case alias.
     *
     * @return Attribute<int, int>
     */
    protected function novaTokens(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => (int) ($attributes['NOVA_tokens'] ?? $attributes['nova_tokens'] ?? 0),
            set: fn ($value) => ['NOVA_tokens' => (int) $value],
        );
    }

    /**
     * Get formatted capital representation (e.g. €1.250.000).
     */
    public function getFormattedCapitalAttribute(): string
    {
        return '€'.number_format($this->capital, 0, ',', '.');
    }
}
