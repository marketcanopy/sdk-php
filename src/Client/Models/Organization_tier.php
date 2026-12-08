<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Organization_tier extends Enum {
    public const FREE = "free";
    public const STARTER = "starter";
    public const PROFESSIONAL = "professional";
    public const ENTERPRISE = "enterprise";
    public const CUSTOM = "custom";
}
