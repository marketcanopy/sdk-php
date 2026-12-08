<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class QuoteFeeLineItem_type extends Enum {
    public const FLAT = "flat";
    public const PERCENT = "percent";
}
