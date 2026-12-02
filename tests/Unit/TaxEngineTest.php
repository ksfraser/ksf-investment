<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Tests\Unit;

use Ksfraser\Investment\Engine\TaxEngine;
use PHPUnit\Framework\TestCase;

/**
 * @BABOK Related: UT-INV-005-001-001
 * @covers \Ksfraser\Investment\Engine\TaxEngine
 */
class TaxEngineTest extends TestCase
{
    public function testComputeTaxableIncomeWithRRSPContribution(): void
    {
        $engine = new TaxEngine();
        $result = $engine->compute(
            80000.0, // book net income
            10000.0, // RRSP deduction
            0.0,
            0.0,
            0.0
        );
        $this->assertSame(70000.0, $result['taxable_income']);
        $this->assertGreaterThan(0.0, $result['estimated_tax']);
    }

    public function testComputeWithdrawalIncreasesTaxableIncome(): void
    {
        $engine = new TaxEngine();
        $base = $engine->compute(80000.0, 0.0, 0.0, 0.0, 0.0);
        $with = $engine->compute(80000.0, 0.0, 10000.0, 0.0, 0.0);
        $this->assertSame($base['taxable_income'] + 10000.0, $with['taxable_income']);
    }

    public function testNegativeTaxableIncomeFloorsAtZero(): void
    {
        $engine = new TaxEngine();
        $result = $engine->compute(10000.0, 20000.0, 0.0, 0.0, 0.0);
        $this->assertSame(0.0, $result['taxable_income']);
        $this->assertSame(0.0, $result['estimated_tax']);
    }

    public function testCustomBrackets(): void
    {
        $engine = new TaxEngine([
        ['min' => 0.0, 'max' => 10000.0, 'rate' => 0.10],
        ['min' => 10000.0, 'max' => null, 'rate' => 0.20],
    ]);
    $result = $engine->compute(15000.0, 0.0, 0.0, 0.0, 0.0);
    $this->assertSame(15000.0, $result['taxable_income']);
    $this->assertSame(1000.0 + 1000.0, $result['estimated_tax']); // 1000 + 1000
    $this->assertSame(0.20, $result['marginal_rate']);
    }
}
