<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Exception;

/**
 * Thrown when GL mapping is missing for a plan type × role.
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-002
 */
class GLMappingNotFoundException extends InvestmentException
{
}
