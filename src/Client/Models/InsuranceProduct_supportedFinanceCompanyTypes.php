<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class InsuranceProduct_supportedFinanceCompanyTypes extends Enum {
    public const PFC = "pfc";
    public const BNPL = "bnpl";
    public const INTERNAL = "internal";
    public const OTHER = "other";
}
