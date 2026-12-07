<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SiteHostingBillingResponse_state extends Enum {
    public const OK = "ok";
    public const GRACE = "grace";
    public const SUSPENDED = "suspended";
}
