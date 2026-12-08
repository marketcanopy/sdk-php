<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PhoneNumberBilling_billingStatus extends Enum {
    public const CURRENT = "current";
    public const PAST_DUE = "past_due";
    public const SUSPENDED = "suspended";
}
