<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class AppointmentStatus extends Enum {
    public const ACTIVE = "active";
    public const PENDING = "pending";
    public const SUSPENDED = "suspended";
    public const TERMINATED = "terminated";
    public const EXPIRED = "expired";
}
