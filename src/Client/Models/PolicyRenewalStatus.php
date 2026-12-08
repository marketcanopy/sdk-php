<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PolicyRenewalStatus extends Enum {
    public const PENDING = "pending";
    public const NOTICED = "noticed";
    public const AWAITING_APPROVAL = "awaiting_approval";
    public const CHARGING = "charging";
    public const AWAITING_SCA = "awaiting_sca";
    public const SUCCEEDED = "succeeded";
    public const FAILED_TERMINAL = "failed_terminal";
    public const SKIPPED = "skipped";
    public const CANCELLED = "cancelled";
}
