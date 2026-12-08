<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CdrCnamMeta_status extends Enum {
    public const PENDING = "pending";
    public const RESOLVED = "resolved";
    public const EMPTY = "empty";
    public const FAILED = "failed";
    public const SKIPPED_BILLING = "skipped_billing";
}
