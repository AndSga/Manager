<?php

namespace App\Services;

use App\Models\NovaToken;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class NovaMarketService
{
    public function applySystemTrade(NovaToken $nova, int $quantity, bool $systemIsSeller): NovaToken
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Trade quantity must be greater than zero.');
        }

        return DB::transaction(function () use ($nova, $quantity, $systemIsSeller): NovaToken {
            $locked = NovaToken::query()->lockForUpdate()->findOrFail($nova->id);
            $oldPrice = (float) $locked->price;
            $newPrice = $systemIsSeller
                ? $oldPrice * pow(1.01, $quantity)
                : $oldPrice * pow(1.01, -$quantity);
            $newPrice = max(round($newPrice, 2), 0.01);
            $growth = (($newPrice - $oldPrice) / $oldPrice) * 100;

            $locked->update([
                'price' => $newPrice,
                'growth_percentage' => round($growth, 4),
            ]);

            return $locked;
        });
    }

    public function calculateSystemPurchaseTotal(float $price, int $quantity): float
    {
        $this->validateTrade($price, $quantity);

        return round($price * (pow(1.01, $quantity) - 1) / 0.01, 2);
    }

    public function calculateSystemSaleTotal(float $price, int $quantity): float
    {
        $this->validateTrade($price, $quantity);

        return round($price * (1 - pow(1.01, -$quantity)) / 0.01, 2);
    }

    private function validateTrade(float $price, int $quantity): void
    {
        if ($price <= 0 || $quantity <= 0) {
            throw new InvalidArgumentException('Price and trade quantity must be greater than zero.');
        }
    }
}
