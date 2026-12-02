<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Tests\Unit;

use Ksfraser\Investment\Engine\ValuationEngine;
use PHPUnit\Framework\TestCase;

/**
 * @BABOK Related: UT-INV-006-001-001
 * @covers \Ksfraser\Investment\Engine\ValuationEngine
 */
class ValuationEngineTest extends TestCase
{
    private $engine;

    protected function setUp(): void
    {
        $this->engine = new ValuationEngine();
    }

    public function testValueHoldingAtGain(): void
    {
        $result = $this->engine->valueHolding(100.0, 12.0, 10.0);
        $this->assertSame(1200.0, $result['market_value']);
        $this->assertSame(1000.0, $result['cost_basis']);
        $this->assertSame(200.0, $result['unrealized_gain_loss']);
    }

    public function testValueHoldingAtLoss(): void
    {
        $result = $this->engine->valueHolding(100.0, 8.0, 10.0);
        $this->assertSame(-200.0, $result['unrealized_gain_loss']);
    }

    public function testRevaluationDelta(): void
    {
        $result = $this->engine->revaluationDelta(100.0, 10.0, 11.0);
        $this->assertSame(1000.0, $result['old_value']);
        $this->assertSame(1100.0, $result['new_value']);
        $this->assertSame(100.0, $result['gain_loss']);
    }
}
