<?php
declare(strict_types=1);

namespace Ksfraser\Investment\VO;

/**
 * Immutable value object for a balanced journal line.
 * amount: positive = debit, negative = credit.
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-003, FR-INV-004
 */
class JournalLine
{
    public $account;
    public $amount;
    public $memo;
    public $date;
    public $dimension_id = 0;
    public $dimension2_id = 0;

    public function __construct(
        string $account,
        float $amount,
        string $memo = '',
        string $date = '',
        int $dimension_id = 0,
        int $dimension2_id = 0
    ) {
        $this->account     = $account;
        $this->amount      = $amount;
        $this->memo        = $memo;
        $this->date        = $date;
        $this->dimension_id   = $dimension_id;
        $this->dimension2_id  = $dimension2_id;
    }
}
