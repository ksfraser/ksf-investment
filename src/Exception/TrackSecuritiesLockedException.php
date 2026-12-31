<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Exception;

/**
 * Thrown when track_securities cannot be disabled once enabled.
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-011
 */
class TrackSecuritiesLockedException extends InvestmentException
{
}
