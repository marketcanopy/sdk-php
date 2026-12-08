<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class OrganizationVerification_status extends Enum {
    public const NOT_REQUIRED = "not_required";
    public const PENDING = "pending";
    public const VERIFIED = "verified";
    public const REJECTED = "rejected";
}
