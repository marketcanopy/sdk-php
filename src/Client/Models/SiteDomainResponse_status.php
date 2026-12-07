<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SiteDomainResponse_status extends Enum {
    public const PENDING = "pending";
    public const VERIFIED = "verified";
    public const VERIFICATION_FAILED = "verification_failed";
    public const UNVERIFIED = "unverified";
}
