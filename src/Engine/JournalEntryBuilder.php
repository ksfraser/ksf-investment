<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Engine;

use Ksfraser\Investment\VO\JournalLine;

/**
 * Builds balanced journal entries for contributions and withdrawals per the
 * agreed double-entry model:
 *
 * Contribution: Dr Investment Asset / Cr Savings.
 * Withdrawal Entry A: Dr Savings (net) + Dr Income Tax Prepaid (asset)
 *   / Cr Investment Asset (gross).
 * Withdrawal Entry B: Dr Withdrawal Offset (equity) / Cr Withdrawal Income (gross).
 *
 * Single Responsibility: journal line construction and balance validation.
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-003, FR-INV-004
 */
class JournalEntryBuilder
{
    /**
     * Build contribution journal lines.
     *
     * @param string $investment_asset_acct
     * @param string $savings_acct
     * @param float $amount
     * @param string $date
     * @param string $memo
     * @return array<int, JournalLine> balanced (sum amounts == 0)
     * @since 1.0.0
     * @BABOK Related: FR-INV-003
     */
    public function contribution(
        string $investment_asset_acct,
        string $savings_acct,
        float $amount,
        string $date,
        string $memo = ''
    ): array {
        $lines = [
            new JournalLine($investment_asset_acct, $amount, $memo, $date),
            new JournalLine($savings_acct, -$amount, $memo, $date),
        ];
        $this->assertBalanced($lines);
        return $lines;
    }

    /**
     * Build withdrawal Entry A (asset movement).
     *
     * @param string $savings_acct
     * @param string $tax_prepaid_acct
     * @param string $investment_asset_acct
     * @param float $gross
     * @param float $withholding
     * @param string $date
     * @param string $memo
     * @return array<int, JournalLine>
     * @since 1.0.0
     * @BABOK Related: FR-INV-004
     */
    public function withdrawalEntryA(
        string $savings_acct,
        string $tax_prepaid_acct,
        string $investment_asset_acct,
        float $gross,
        float $withholding,
        string $date,
        string $memo = ''
    ): array {
        $net = $gross - $withholding;
        $lines = [
            new JournalLine($savings_acct, $net, $memo, $date),
            new JournalLine($tax_prepaid_acct, $withholding, $memo, $date),
            new JournalLine($investment_asset_acct, -$gross, $memo, $date),
        ];
        $this->assertBalanced($lines);
        return $lines;
    }

    /**
     * Build withdrawal Entry B (taxable income recognition).
     *
     * @param string $withdrawal_offset_acct
     * @param string $withdrawal_income_acct
     * @param float $gross
     * @param string $date
     * @param string $memo
     * @return array<int, JournalLine>
     * @since 1.0.0
     * @BABOK Related: FR-INV-004
     */
    public function withdrawalEntryB(
        string $withdrawal_offset_acct,
        string $withdrawal_income_acct,
        float $gross,
        string $date,
        string $memo = ''
    ): array {
        $lines = [
            new JournalLine($withdrawal_offset_acct, $gross, $memo, $date),
            new JournalLine($withdrawal_income_acct, -$gross, $memo, $date),
        ];
        $this->assertBalanced($lines);
        return $lines;
    }

    /**
     * Assert journal lines sum to zero (balanced).
     *
     * @param JournalLine[] $lines
     * @return void
     * @throws \Ksfraser\Investment\Exception\UnbalancedJournalException
     * @since 1.0.0
     * @BABOK Related: FR-INV-003, FR-INV-004
     */
    private function assertBalanced(array $lines): void
    {
        $sum = 0.0;
        foreach ($lines as $line) {
            $sum += $line->amount;
        }
        if (abs($sum) > 0.005) {
            throw new \Ksfraser\Investment\Exception\UnbalancedJournalException(
                sprintf('Journal not balanced: sum=%.4f', $sum)
            );
        }
    }
}
