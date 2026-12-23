<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SideConversationMessage_delivery extends Enum {
    public const QUEUED = "queued";
    public const SUPPRESSED = "suppressed";
    public const FAILED = "failed";
}
