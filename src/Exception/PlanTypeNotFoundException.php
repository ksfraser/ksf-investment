<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Exception;

/**
 * Thrown when a requested plan type is not registered or inactive.
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-001
 */
class PlanTypeNotFoundException extends InvestmentException
{
}
