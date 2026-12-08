<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SubmissionCarrierResult_status extends Enum {
    public const SUCCESS = "success";
    public const FAILED = "failed";
    public const SKIPPED = "skipped";
    public const PENDING = "pending";
}
