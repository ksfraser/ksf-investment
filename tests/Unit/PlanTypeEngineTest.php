<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Tests\Unit;

use Ksfraser\Investment\Engine\PlanTypeEngine;
use PHPUnit\Framework\TestCase;

/**
 * @BABOK Related: UT-INV-001-001-001
 * @covers \Ksfraser\Investment\Engine\PlanTypeEngine
 */
class PlanTypeEngineTest extends TestCase
{
    private $engine;

    protected function setUp(): void
    {
        $this->engine = new PlanTypeEngine();
    }

    public function testGetRegisteredPlanType(): void
    {
        $rrsp = $this->engine->get('RRSP');
        $this->assertSame('RRSP', $rrsp->code);
        $this->assertTrue($rrsp->tax_deductible_contributions);
        $this->assertTrue($rrsp->taxable_withdrawals);
        $this->assertTrue($rrsp->active);
    }

    public function testGetByAliasFhspResolvesToFhsa(): void
    {
        $fhsa = $this->engine->get('FHSP');
        $this->assertSame('FHSA', $fhsa->code);
        $this->assertTrue($fhsa->tax_deductible_contributions);
    }

    public function testGetByAliasDrspResolvesToRdsp(): void
    {
        $rdsp = $this->engine->get('DRSP');
        $this->assertSame('RDSP', $rdsp->code);
    }

    public function testGetUnknownThrows(): void
    {
        $this->expectException(\Ksfraser\Investment\Exception\PlanTypeNotFoundException::class);
        $this->engine->get('NOPE');
    }

    public function testAllReturnsSeedTypes(): void
    {
        $all = $this->engine->all();
        $this->assertArrayHasKey('RRSP', $all);
        $this->assertArrayHasKey('TFSA', $all);
        $this->assertArrayHasKey('RDSP', $all);
    }

    public function testHasKnownAndUnknown(): void
    {
        $this->assertTrue($this->engine->has('TFSA'));
        $this->assertFalse($this->engine->has('UNKNOWN'));
    }
}
