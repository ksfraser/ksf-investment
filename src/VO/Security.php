<?php
declare(strict_types=1);

namespace Ksfraser\Investment\VO;

/**
 * Immutable value object describing a security / asset.
 *
 * @since 1.0.0
 * @BABOK Related: FR-INV-006
 */
class Security
{
    public $security_id;
    public $symbol;
    public $fund_code;
    public $name;
    public $asset_class;
    public $identifier_type;
    public $valuation_method;
    public $currency = 'CAD';
    public $active = true;

    public function __construct(array $data)
    {
        $this->security_id    = isset($data['security_id']) ? (int) $data['security_id'] : null;
        $this->symbol         = $data['symbol'] ?? '';
        $this->fund_code      = $data['fund_code'] ?? '';
        $this->name           = $data['name'] ?? '';
        $this->asset_class    = $data['asset_class'] ?? 'stock';
        $this->identifier_type = $data['identifier_type'] ?? 'symbol';
        $this->valuation_method = $data['valuation_method'] ?? 'daily_market';
        $this->currency       = $data['currency'] ?? 'CAD';
        $this->active         = (bool) ($data['active'] ?? true);
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
