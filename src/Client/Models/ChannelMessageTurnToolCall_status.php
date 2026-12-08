<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChannelMessageTurnToolCall_status extends Enum {
    public const COMPLETED = "completed";
    public const FAILED = "failed";
    public const AWAITING_APPROVAL = "awaiting_approval";
    public const DENIED = "denied";
}
