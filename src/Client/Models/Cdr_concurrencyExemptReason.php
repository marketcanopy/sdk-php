<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Cdr_concurrencyExemptReason extends Enum {
    public const VOICEDROP = "voicedrop";
    public const COLD_TRANSFER = "coldTransfer";
    public const WARM_TRANSFER = "warmTransfer";
    public const PARKED = "parked";
}
