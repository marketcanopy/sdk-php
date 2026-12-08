<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class UsageStatementResponseDto_periodStatus extends Enum {
    public const OPEN = "open";
    public const GRACE = "grace";
    public const FINALIZED = "finalized";
}
