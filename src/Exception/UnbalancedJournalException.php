<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Exception;

/**
 * Thrown when a journal entry is not balanced.
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-003, FR-INV-004
 */
class UnbalancedJournalException extends InvestmentException
{
}
