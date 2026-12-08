<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TermFinancingInstallment_status extends Enum {
    public const SCHEDULED = "scheduled";
    public const PAID = "paid";
    public const MISSED = "missed";
}
