<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PolicyStatus extends Enum {
    public const PENDING_BIND = "pending_bind";
    public const ACTIVE = "active";
    public const CANCELED = "canceled";
    public const EXPIRED = "expired";
}
