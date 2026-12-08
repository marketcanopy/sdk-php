<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PolicyRenewalAttemptOutcome extends Enum {
    public const SUCCEEDED = "succeeded";
    public const SOFT_DECLINE = "soft_decline";
    public const HARD_DECLINE = "hard_decline";
    public const REQUIRES_ACTION = "requires_action";
}
