<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $player_id
 * @property int $holding_id
 * @property float $capital_supplied
 * @property float $own_percentage
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class HoldingMember extends Model
{
    protected $table = 'holding_members';

    protected $fillable = [
        'player_id',
        'holding_id',
        'capital_supplied',
        'own_percentage',
    ];

    protected function casts(): array
    {
        return [
            'player_id' => 'integer',
            'holding_id' => 'integer',
            'capital_supplied' => 'float',
            'own_percentage' => 'float',
        ];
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
