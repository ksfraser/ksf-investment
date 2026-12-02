<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Engine;

/**
 * Valuation engine.
 *
 * Computes market value, cost basis, unrealized gain/loss for holdings, and
 * revaluation deltas when prices change. Treats each security like a daily
 * quoted instrument (spot price), including precious metals.
 *
 * Single Responsibility: security valuation math.
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-006
 */
class ValuationEngine
{
    /**
     * Value a holding at a given price.
     *
     * @param float $quantity
     * @param float $price
     * @param float $cost_basis_per_unit
     * @return array{market_value: float, cost_basis: float, unrealized_gain_loss: float}
     * @since 1.0.0
     * @BABOK Related: FR-INV-006
     */
    public function valueHolding(
        float $quantity,
        float $price,
        float $cost_basis_per_unit
    ): array {
        $market_value  = round($quantity * $price, 2);
        $cost_basis    = round($quantity * $cost_basis_per_unit, 2);
        $unrealized    = round($market_value - $cost_basis, 2);
        return [
            'market_value'        => $market_value,
            'cost_basis'          => $cost_basis,
            'unrealized_gain_loss' => $unrealized,
        ];
    }

    /**
     * Compute revaluation delta between old and new price for a holding.
     *
     * @param float $quantity
     * @param float $old_price
     * @param float $new_price
     * @return array{old_value: float, new_value: float, gain_loss: float}
     * @since 1.0.0
     * @BABOK Related: FR-INV-006
     */
    public function revaluationDelta(
        float $quantity,
        float $old_price,
        float $new_price
    ): array {
        $old_value = round($quantity * $old_price, 2);
        $new_value = round($quantity * $new_price, 2);
        $gain_loss = round($new_value - $old_value, 2);
        return [
            'old_value' => $old_value,
            'new_value' => $new_value,
            'gain_loss' => $gain_loss,
        ];
    }
}
