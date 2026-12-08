<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class UserMe_onboardingStatus extends Enum {
    public const PENDING_ORG = "pending_org";
    public const PENDING_PROFILE = "pending_profile";
    public const COMPLETE = "complete";
}
