<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CdrVoipMeta_callClass extends Enum {
    public const DOMESTIC = "domestic";
    public const INTERNATIONAL = "international";
    public const TOLLFREE = "tollfree";
    public const EMERGENCY = "emergency";
}
