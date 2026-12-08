<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PhoneNumber_status extends Enum {
    public const PENDING_VALIDATION = "pending_validation";
    public const ACTIVE = "active";
    public const SUSPENDED = "suspended";
    public const RELEASED = "released";
}
