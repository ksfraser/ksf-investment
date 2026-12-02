<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Exception;

/**
 * Thrown when a plan is locked/closed (e.g. death date set).
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-009
 */
class PlanLockedException extends InvestmentException
{
}
