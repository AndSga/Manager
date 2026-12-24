<?php

namespace App\Services;

use App\Models\Company;
use App\Models\CompanyGrowthHistory;
use App\Models\Game;
use App\Models\GameEvent;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class MarketPriceService
{
    /**
     * Apply the price impact of a trade between the System and a player or Holding.
     */
    public function applySystemTrade(Company $company, int $quantity, bool $systemIsSeller, ?int $turnNumber = null): bool
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Trade quantity must be greater than zero.');
        }

        $multiplier = $systemIsSeller
            ? pow(1.002, $quantity)
            : pow(1.002, -$quantity);

        return $this->updatePrice($company, $multiplier, $turnNumber);
    }

    public function calculateSystemPurchaseTotal(float $price, int $quantity): float
    {
        $this->validateTrade($price, $quantity);

        return round($price * (pow(1.002, $quantity) - 1) / 0.002, 2);
    }

    public function calculateSystemSaleTotal(float $price, int $quantity): float
    {
        $this->validateTrade($price, $quantity);

        return round($price * (1 - pow(1.002, -$quantity)) / 0.002, 2);
    }

    /**
     * Apply a percentage price effect from a market game event.
     */
    public function applyGameEvent(GameEvent $event): bool
    {
        if ($event->category !== 'market_event' || (float) $event->price_effect_percentage === 0.0) {
            return false;
        }

        if ($event->target_company === null || $event->game_id === null) {
            throw new InvalidArgumentException('Market price events require a game and target company.');
        }

        $company = Company::query()
            ->where('game_id', $event->game_id)
            ->where(function ($query) use ($event) {
                $query->where('ticker', $event->target_company)
                    ->orWhere('name', $event->target_company);
            })
            ->first();

        if (! $company instanceof Company) {
            throw (new ModelNotFoundException)->setModel(Company::class, [$event->target_company]);
        }

        $multiplier = 1 + ((float) $event->price_effect_percentage / 100);
        if ($multiplier < 0) {
            throw new InvalidArgumentException('Market event price effects cannot reduce price below zero.');
        }

        return $this->updatePrice(
            $company,
            $multiplier,
            (int) $event->turn_number,
            skipSubEuroChanges: true,
        );
    }

    private function updatePrice(Company $company, float $multiplier, ?int $turnNumber, bool $skipSubEuroChanges = false): bool
    {
        return DB::transaction(function () use ($company, $multiplier, $turnNumber, $skipSubEuroChanges): bool {
            $lockedCompany = Company::query()->lockForUpdate()->findOrFail($company->id);
            $currentPrice = (float) $lockedCompany->shares_value;
            $updatedPrice = $currentPrice * $multiplier;
            $updatedPrice = round($updatedPrice, 2);
            if ($skipSubEuroChanges && abs($updatedPrice - $currentPrice) < 1) {
                return false;
            }

            $lockedCompany->update(['shares_value' => $updatedPrice]);

            $turnNumber ??= $lockedCompany->game_id
                ? Game::query()->whereKey($lockedCompany->game_id)->value('current_turn')
                : 1;

            CompanyGrowthHistory::create([
                'company_id' => $lockedCompany->id,
                'growth_percentage' => (($updatedPrice - $currentPrice) / $currentPrice) * 100,
                'price_after_growth' => $updatedPrice,
                'turn_number' => (int) $turnNumber,
            ]);

            return true;
        });
    }

    private function validateTrade(float $price, int $quantity): void
    {
        if ($price <= 0 || $quantity <= 0) {
            throw new InvalidArgumentException('Price and trade quantity must be greater than zero.');
        }
    }
}
