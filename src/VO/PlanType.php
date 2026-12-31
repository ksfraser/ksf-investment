<?php
declare(strict_types=1);

namespace Ksfraser\Investment\VO;

/**
 * Immutable value object describing a registered plan type and its tax flags.
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-001
 */
class PlanType
{
    public $code;
    public $name;
    public $alias;
    public $tax_deductible_contributions;
    public $taxable_withdrawals;
    public $tax_free_growth;
    public $locked_in;
    public $annual_contribution_limit;
    public $lifetime_limit;
    public $minimum_withdrawal_rule;
    public $withholding_on_withdrawal;
    public $pension_credit_eligible;
    public $reporting_slip_type;
    public $active;

    public function __construct(array $data)
    {
        $this->code                      = $data['code'] ?? '';
        $this->name                      = $data['name'] ?? '';
        $this->alias                     = $data['alias'] ?? '';
        $this->tax_deductible_contributions = (bool) ($data['tax_deductible_contributions'] ?? false);
        $this->taxable_withdrawals       = (bool) ($data['taxable_withdrawals'] ?? false);
        $this->tax_free_growth           = (bool) ($data['tax_free_growth'] ?? false);
        $this->locked_in                 = (bool) ($data['locked_in'] ?? false);
        $this->annual_contribution_limit = (float) ($data['annual_contribution_limit'] ?? 0.0);
        $this->lifetime_limit            = (float) ($data['lifetime_limit'] ?? 0.0);
        $this->minimum_withdrawal_rule   = $data['minimum_withdrawal_rule'] ?? null;
        $this->withholding_on_withdrawal = (bool) ($data['withholding_on_withdrawal'] ?? false);
        $this->pension_credit_eligible   = (bool) ($data['pension_credit_eligible'] ?? false);
        $this->reporting_slip_type       = $data['reporting_slip_type'] ?? null;
        $this->active                    = (bool) ($data['active'] ?? true);
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
