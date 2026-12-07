<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SiteServing_state extends Enum {
    public const LIVE = "live";
    public const PARKED = "parked";
    public const MAINTENANCE = "maintenance";
    public const OFF = "off";
    public const BILLING_SUSPENDED = "billing_suspended";
    public const ABUSE_SUSPENDED = "abuse_suspended";
}
