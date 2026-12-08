<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SubmissionCarrierResult_outcome extends Enum {
    public const PREPARED_NOT_SUBMITTED = "prepared_not_submitted";
    public const QUOTED = "quoted";
    public const PENDING_UNDERWRITING = "pending_underwriting";
    public const DECLINED = "declined";
    public const FAILED = "failed";
    public const CANCELLED = "cancelled";
}
