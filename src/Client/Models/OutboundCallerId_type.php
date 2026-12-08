<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class OutboundCallerId_type extends Enum {
    public const EXISTING_NUMBER = "existing_number";
    public const EXTERNAL_NUMBER = "external_number";
    public const NUMBER_POOL = "number_pool";
}
