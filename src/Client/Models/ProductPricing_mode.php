<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ProductPricing_mode extends Enum {
    public const API = "api";
    public const FIXED = "fixed";
    public const MANUAL = "manual";
    public const FORMULA = "formula";
    public const BROWSER = "browser";
}
