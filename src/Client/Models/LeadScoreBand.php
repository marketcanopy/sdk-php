<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class LeadScoreBand extends Enum {
    public const HOT = "hot";
    public const WARM = "warm";
    public const COLD = "cold";
}
