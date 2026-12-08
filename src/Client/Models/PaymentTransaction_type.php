<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PaymentTransaction_type extends Enum {
    public const PAYMENT = "payment";
    public const REFUND = "refund";
}
