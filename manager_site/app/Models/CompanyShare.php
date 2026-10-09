<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $player_id
 * @property int|null $holding_id
 * @property int $company_id
 * @property string $holder_type
 * @property int $quantity
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class CompanyShare extends Model
{
    protected $table = 'company_shares';

    protected $fillable = [
        'player_id',
        'holding_id',
        'company_id',
        'holder_type',
        'quantity',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'holder_type' => 'PLAYER',
        'quantity' => 0,
    ];

    protected function casts(): array
    {
        return [
            'player_id' => 'integer',
            'holding_id' => 'integer',
            'company_id' => 'integer',
            'quantity' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Company, $this>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * @return BelongsTo<Player, $this>
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    /**
     * @return BelongsTo<Holding, $this>
     */
    public function holding(): BelongsTo
    {
        return $this->belongsTo(Holding::class);
    }
}
