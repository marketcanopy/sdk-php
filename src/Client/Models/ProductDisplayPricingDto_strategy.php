<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ProductDisplayPricingDto_strategy extends Enum {
    public const LOWEST = "lowest";
    public const HIGHEST = "highest";
    public const PREFERRED = "preferred";
}
