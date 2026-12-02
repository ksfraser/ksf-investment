<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Tests\Unit;

use Ksfraser\Investment\Engine\JournalEntryBuilder;
use Ksfraser\Investment\VO\JournalLine;
use PHPUnit\Framework\TestCase;

/**
 * @BABOK Related: UT-INV-003-001-001, UT-INV-004-001-001
 * @covers \Ksfraser\Investment\Engine\JournalEntryBuilder
 */
class JournalEntryBuilderTest extends TestCase
{
    private $builder;

    protected function setUp(): void
    {
        $this->builder = new JournalEntryBuilder();
    }

    public function testContributionIsBalanced(): void
    {
        $lines = $this->builder->contribution('INV_RRSP', 'SAVINGS', 10000.0, '2026-01-01', 'RRSP contrib');
        $sum = 0.0;
        foreach ($lines as $line) {
            $sum += $line->amount;
        }
        $this->assertSame(0.0, $sum);
        $this->assertSame('INV_RRSP', $lines[0]->account);
        $this->assertSame(10000.0, $lines[0]->amount);
        $this->assertSame('SAVINGS', $lines[1]->account);
        $this->assertSame(-10000.0, $lines[1]->amount);
    }

    public function testWithdrawalEntryAIsBalanced(): void
    {
        $lines = $this->builder->withdrawalEntryA(
            'SAVINGS', 'TAX_PREPAID', 'INV_RRSP', 10000.0, 2000.0, '2026-01-02', 'withdrawal'
        );
        $sum = 0.0;
        foreach ($lines as $line) {
            $sum += $line->amount;
        }
        $this->assertSame(0.0, $sum);
        $this->assertInstanceOf(JournalLine::class, $lines[0]);
    }

    public function testWithdrawalEntryBIsBalanced(): void
    {
        $lines = $this->builder->withdrawalEntryB(
            'WITHDRAWAL_OFFSET', 'WITHDRAWAL_INCOME', 10000.0, '2026-01-02', 'withdrawal income'
        );
        $sum = 0.0;
        foreach ($lines as $line) {
            $sum += $line->amount;
        }
        $this->assertSame(0.0, $sum);
        $this->assertSame(10000.0, $lines[0]->amount);
        $this->assertSame(-10000.0, $lines[1]->amount);
    }
}
