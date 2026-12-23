<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SchedulingEventTypePayment_kind extends Enum {
    public const CARD = "card";
    public const DEPOSIT = "deposit";
    public const FULL = "full";
}
