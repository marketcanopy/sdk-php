<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CoverageDates_effectiveDateMode extends Enum {
    public const CUSTOMER_SELECTABLE = "customer_selectable";
    public const DERIVED = "derived";
    public const SOURCE_FIELD = "source_field";
}
