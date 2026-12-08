<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChannelMessageTurnSummary_outcome extends Enum {
    public const REPLIED = "replied";
    public const FAILED = "failed";
    public const AWAITING_APPROVAL = "awaiting_approval";
    public const DENIED = "denied";
    public const PASSED = "passed";
    public const SKIPPED = "skipped";
}
