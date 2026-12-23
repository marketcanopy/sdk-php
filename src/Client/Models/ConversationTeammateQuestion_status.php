<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationTeammateQuestion_status extends Enum {
    public const OPEN = "open";
    public const ANSWERED = "answered";
    public const EXPIRED = "expired";
    public const CANCELLED = "cancelled";
}
