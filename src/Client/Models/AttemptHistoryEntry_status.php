<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class AttemptHistoryEntry_status extends Enum {
    public const SENT = "sent";
    public const FAILED = "failed";
}
