<?php
declare(strict_types=1);

namespace Ksfraser\Investment\Exception;

/**
 * Base exception for the ksf-investment package.
 *
 * @since 1.0.0
 * @BABOK Related: NFR-INV-005 error handling
 */
class InvestmentException extends \Exception
{
    public function __construct(string $message, int $code = 0, \Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
