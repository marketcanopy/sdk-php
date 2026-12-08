<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PhoneNumberPortAction_status extends Enum {
    public const DRAFT = "draft";
    public const PENDING = "pending";
    public const CHANGES = "changes";
    public const FAILED = "failed";
    public const PROCESSING = "processing";
    public const ACTION_REQUIRED = "action_required";
    public const COMPLETED = "completed";
    public const CANCELED = "canceled";
    public const SUBMITTED = "submitted";
    public const FOC_SET = "foc_set";
    public const PORTED = "ported";
    public const REJECTED = "rejected";
}
