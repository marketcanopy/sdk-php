<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SiteDomainTlsResponse_status extends Enum {
    public const PENDING = "pending";
    public const ACTIVE = "active";
    public const FAILED = "failed";
}
