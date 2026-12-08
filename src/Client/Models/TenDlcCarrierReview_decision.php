<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TenDlcCarrierReview_decision extends Enum {
    public const NOT_STARTED = "not_started";
    public const PENDING = "pending";
    public const APPROVED = "approved";
    public const REJECTED = "rejected";
    public const INACTIVE = "inactive";
}
