<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class DomainVerificationDto_status extends Enum {
    public const PENDING = "pending";
    public const VERIFIED = "verified";
    public const FAILED = "failed";
    public const EXPIRED = "expired";
}
