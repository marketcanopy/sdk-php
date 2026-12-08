<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PaymentPlanType extends Enum {
    public const ONE_TIME = "one_time";
    public const FINANCED = "financed";
}
