<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PaymentTransaction_tenderType extends Enum {
    public const STRIPE = "stripe";
    public const CHECK = "check";
    public const WIRE = "wire";
    public const ACH = "ach";
    public const CASH = "cash";
    public const OTHER = "other";
    public const EXTERNAL = "external";
}
