<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PhoneNumberPortNumber_status extends Enum {
    public const PENDING = "pending";
    public const SUBMITTED = "submitted";
    public const FOC_SET = "foc_set";
    public const ACTION_REQUIRED = "action_required";
    public const PORTED = "ported";
    public const REJECTED = "rejected";
    public const CANCELED = "canceled";
}
