<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Organization_status extends Enum {
    public const ACTIVE = "active";
    public const SUSPENDED = "suspended";
    public const TERMINATED = "terminated";
    public const ARCHIVED = "archived";
}
