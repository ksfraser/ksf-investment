<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Engine;

/**
 * Tax engine.
 *
 * Computes taxable income and estimated tax liability from book P&L plus
 * RRSP/FHSA deductions, taxable withdrawals, grossed-up dividends and capital
 * gains. Uses configurable federal/provincial brackets. Estimates only; not a
 * tax return.
 *
 * Single Responsibility: taxable income and estimated tax computation.
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-005
 */
class TaxEngine
{
    private $brackets = [];

    public function __construct(array $brackets = [])
    {
        $this->brackets = $brackets ?: $this->defaultBrackets();
    }

    private function defaultBrackets(): array
    {
        // Illustrative federal + average provincial combined brackets (CAD).
        // Configure per province/year in production.
        return [
            ['min' => 0.0,        'max' => 50197.0,  'rate' => 0.20],
            ['min' => 50197.0,    'max' => 100392.0, 'rate' => 0.30],
            ['min' => 100392.0,   'max' => 155625.0, 'rate' => 0.36],
            ['min' => 155625.0,   'max' => 221708.0, 'rate' => 0.41],
            ['min' => 221708.0,   'max' => null,     'rate' => 0.46],
        ];
    }

    /**
     * Compute taxable income and estimated tax.
     *
     * @param float $book_net_income
     * @param float $deductions         RRSP/FHSA contributions (deductible)
     * @param float $taxable_withdrawals
     * @param float $grossed_up_dividends
     * @param float $capital_gains
     * @return array{taxable_income: float, estimated_tax: float, marginal_rate: float, brackets_hit: array}
     * @since 1.0.0
     * @BABOK Related: FR-INV-005
     */
    public function compute(
        float $book_net_income,
        float $deductions,
        float $taxable_withdrawals,
        float $grossed_up_dividends,
        float $capital_gains
    ): array {
        $taxable_income = $book_net_income - $deductions
            + $taxable_withdrawals + $grossed_up_dividends + $capital_gains;
        if ($taxable_income < 0.0) {
            $taxable_income = 0.0;
        }

        $tax = 0.0;
        $prev = 0.0;
        $marginal_rate = 0.0;
        $brackets_hit = [];
        foreach ($this->brackets as $bracket) {
            $min = (float) $bracket['min'];
            $max = isset($bracket['max']) && $bracket['max'] !== null
                ? (float) $bracket['max']
                : null;
            $rate = (float) $bracket['rate'];
            if ($taxable_income > $min) {
                $upper = $max !== null ? min($taxable_income, $max) : $taxable_income;
                $chunk = $upper - $min;
                if ($chunk > 0) {
                    $tax += $chunk * $rate;
                    $marginal_rate = $rate;
                    $brackets_hit[] = ['min' => $min, 'max' => $max, 'rate' => $rate, 'amount' => $chunk];
                }
            }
        }

        return [
            'taxable_income'  => round($taxable_income, 2),
            'estimated_tax'   => round($tax, 2),
            'marginal_rate'   => $marginal_rate,
            'brackets_hit'    => $brackets_hit,
        ];
    }

    /**
     * Set custom brackets (e.g. per province/year).
     *
     * @param array $brackets
     * @return void
     * @since 1.0.0
     * @BABOK Related: FR-INV-005
     */
    public function setBrackets(array $brackets): void
    {
        $this->brackets = $brackets;
    }
}
