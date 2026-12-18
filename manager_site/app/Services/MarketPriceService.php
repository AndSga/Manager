<?php

namespace App\Services;

use App\Models\Company;
use InvalidArgumentException;

class MarketPriceService
{
    /**
     * Apply the price impact of a trade between the System and a player or Holding.
     */
    public function applySystemTrade(Company $company, int $quantity, bool $systemIsSeller): bool
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Trade quantity must be greater than zero.');
        }

        $currentPrice = (float) $company->shares_value;
        $changePercentage = ($quantity / 10) * 2;
        $priceMovement = $currentPrice * ($changePercentage / 100);

        if ($priceMovement < 1) {
            return false;
        }

        $direction = $systemIsSeller ? 1 : -1;
        $updatedPrice = max(0, round($currentPrice + ($direction * $priceMovement), 2));

        $company->update(['shares_value' => $updatedPrice]);

        return true;
    }
}
