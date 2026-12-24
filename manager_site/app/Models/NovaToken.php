<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class NovaToken extends Model
{
    use HasFactory;

    protected $table = 'nova_tokens';

    protected $fillable = [
        'game_id',
        'price',
        'quantity',
        'available_quantity',
        'risk',
        'growth_percentage',
    ];

    protected function casts(): array
    {
        return [
            'game_id' => 'integer',
            'price' => 'decimal:2',
            'quantity' => 'integer',
            'available_quantity' => 'integer',
            'risk' => 'integer',
            'growth_percentage' => 'decimal:4',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (NovaToken $nova) {
            Transaction::query()
                ->where('asset_type', $nova->getMorphClass())
                ->where('asset_id', $nova->id)
                ->delete();
        });
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function transactions(): MorphMany
    {
        return $this->morphMany(Transaction::class, 'asset');
    }
}
