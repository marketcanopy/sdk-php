<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class VoipAvailableNumber_type extends Enum {
    public const LOCAL = "local";
    public const TOLLFREE = "tollfree";
    public const MOBILE = "mobile";
}
