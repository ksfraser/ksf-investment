<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Engine;

use Ksfraser\Investment\Exception\PlanTypeNotFoundException;
use Ksfraser\Investment\VO\PlanType;

/**
 * Plan type registry engine.
 *
 * Holds the seeded Canadian registered plan types and their tax treatment
 * flags. Plan types are data-driven so admins can add future types (e.g. if
 * RRSP and RRIF are combined).
 *
 * Single Responsibility: plan type metadata and alias resolution.
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-001
 */
class PlanTypeEngine
{
    private $types = [];

    public function __construct()
    {
        $this->seedDefaultTypes();
    }

    private function seedDefaultTypes(): void
    {
        $this->types = [
            'RRSP' => [
                'code'                        => 'RRSP',
                'name'                        => 'Registered Retirement Savings Plan',
                'alias'                       => '',
                'tax_deductible_contributions' => true,
                'taxable_withdrawals'         => true,
                'tax_free_growth'             => true,
                'locked_in'                   => false,
                'annual_contribution_limit'   => 0.0,
                'lifetime_limit'              => 0.0,
                'minimum_withdrawal_rule'     => null,
                'withholding_on_withdrawal'   => true,
                'pension_credit_eligible'     => false,
                'reporting_slip_type'         => 'T4RSP',
                'active'                      => true,
            ],
            'TFSA' => [
                'code'                        => 'TFSA',
                'name'                        => 'Tax-Free Savings Account',
                'alias'                       => '',
                'tax_deductible_contributions' => false,
                'taxable_withdrawals'         => false,
                'tax_free_growth'             => true,
                'locked_in'                   => false,
                'annual_contribution_limit'   => 0.0,
                'lifetime_limit'              => 0.0,
                'minimum_withdrawal_rule'     => null,
                'withholding_on_withdrawal'   => false,
                'pension_credit_eligible'     => false,
                'reporting_slip_type'         => null,
                'active'                      => true,
            ],
            'RESP' => [
                'code'                        => 'RESP',
                'name'                        => 'Registered Education Savings Plan',
                'alias'                       => '',
                'tax_deductible_contributions' => false,
                'taxable_withdrawals'         => true,
                'tax_free_growth'             => true,
                'locked_in'                   => false,
                'annual_contribution_limit'   => 0.0,
                'lifetime_limit'              => 50000.0,
                'minimum_withdrawal_rule'     => null,
                'withholding_on_withdrawal'   => false,
                'pension_credit_eligible'     => false,
                'reporting_slip_type'         => 'T4A',
                'active'                      => true,
            ],
            'RRIF' => [
                'code'                        => 'RRIF',
                'name'                        => 'Registered Retirement Income Fund',
                'alias'                       => '',
                'tax_deductible_contributions' => false,
                'taxable_withdrawals'         => true,
                'tax_free_growth'             => true,
                'locked_in'                   => false,
                'annual_contribution_limit'   => 0.0,
                'lifetime_limit'              => 0.0,
                'minimum_withdrawal_rule'     => 'cra_factor',
                'withholding_on_withdrawal'   => true,
                'pension_credit_eligible'     => true,
                'reporting_slip_type'         => 'T4RIF',
                'active'                      => true,
            ],
            'LIRA' => [
                'code'                        => 'LIRA',
                'name'                        => 'Locked-In Retirement Account',
                'alias'                       => '',
                'tax_deductible_contributions' => false,
                'taxable_withdrawals'         => true,
                'tax_free_growth'             => true,
                'locked_in'                   => true,
                'annual_contribution_limit'   => 0.0,
                'lifetime_limit'              => 0.0,
                'minimum_withdrawal_rule'     => null,
                'withholding_on_withdrawal'   => true,
                'pension_credit_eligible'     => false,
                'reporting_slip_type'         => 'T4RIF',
                'active'                      => true,
            ],
            'LRSP' => [
                'code'                        => 'LRSP',
                'name'                        => 'Locked-In Retirement Savings Plan',
                'alias'                       => '',
                'tax_deductible_contributions' => false,
                'taxable_withdrawals'         => true,
                'tax_free_growth'             => true,
                'locked_in'                   => true,
                'annual_contribution_limit'   => 0.0,
                'lifetime_limit'              => 0.0,
                'minimum_withdrawal_rule'     => null,
                'withholding_on_withdrawal'   => true,
                'pension_credit_eligible'     => false,
                'reporting_slip_type'         => 'T4RIF',
                'active'                      => true,
            ],
            'FHSA' => [
                'code'                        => 'FHSA',
                'name'                        => 'First Home Savings Account',
                'alias'                       => 'FHSP',
                'tax_deductible_contributions' => true,
                'taxable_withdrawals'         => false,
                'tax_free_growth'             => true,
                'locked_in'                   => false,
                'annual_contribution_limit'   => 8000.0,
                'lifetime_limit'              => 40000.0,
                'minimum_withdrawal_rule'     => null,
                'withholding_on_withdrawal'   => false,
                'pension_credit_eligible'     => false,
                'reporting_slip_type'         => 'T4FHSA',
                'active'                      => true,
            ],
            'RDSP' => [
                'code'                        => 'RDSP',
                'name'                        => 'Registered Disability Savings Plan',
                'alias'                       => 'DRSP',
                'tax_deductible_contributions' => false,
                'taxable_withdrawals'         => true,
                'tax_free_growth'             => true,
                'locked_in'                   => false,
                'annual_contribution_limit'   => 0.0,
                'lifetime_limit'              => 200000.0,
                'minimum_withdrawal_rule'     => null,
                'withholding_on_withdrawal'   => true,
                'pension_credit_eligible'     => false,
                'reporting_slip_type'         => 'T4A',
                'active'                      => true,
            ],
            'DPSP' => [
                'code'                        => 'DPSP',
                'name'                        => 'Deferred Profit Sharing Plan',
                'alias'                       => '',
                'tax_deductible_contributions' => false,
                'taxable_withdrawals'         => true,
                'tax_free_growth'             => true,
                'locked_in'                   => false,
                'annual_contribution_limit'   => 0.0,
                'lifetime_limit'              => 0.0,
                'minimum_withdrawal_rule'     => null,
                'withholding_on_withdrawal'   => true,
                'pension_credit_eligible'     => false,
                'reporting_slip_type'         => 'T4PSP',
                'active'                      => true,
            ],
        ];
    }

    /**
     * Get a plan type by code. Resolves aliases (e.g. FHSP -> FHSA, DRSP -> RDSP).
     *
     * @param string $code Plan type code or alias
     * @return PlanType
     * @throws PlanTypeNotFoundException
     * @since 1.0.0
     * @BABOK Related: FR-INV-001
     */
    public function get(string $code): PlanType
    {
        $key = strtoupper(trim($code));
        // Resolve alias to canonical code.
        foreach ($this->types as $canonical => $data) {
            if (!empty($data['alias']) && strtoupper($data['alias']) === $key) {
                $key = $canonical;
                break;
            }
        }
        if (!isset($this->types[$key])) {
            throw new PlanTypeNotFoundException('Plan type not found: ' . $code);
        }
        return new PlanType($this->types[$key]);
    }

    /**
     * List all registered plan types.
     *
     * @return PlanType[]
     * @since 1.0.0
     * @BABOK Related: FR-INV-001
     */
    public function all(): array
    {
        $out = [];
        foreach ($this->types as $code => $data) {
            $out[$code] = new PlanType($data);
        }
        return $out;
    }

    /**
     * Check whether a plan type code (or alias) is known.
     *
     * @param string $code
     * @return bool
     * @since 1.0.0
     * @BABOK Related: FR-INV-001
     */
    public function has(string $code): bool
    {
        try {
            $this->get($code);
            return true;
        } catch (PlanTypeNotFoundException $e) {
            return false;
        }
    }
}
