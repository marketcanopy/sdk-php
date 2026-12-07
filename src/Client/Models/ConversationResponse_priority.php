<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationResponse_priority extends Enum {
    public const URGENT = "urgent";
    public const NORMAL = "normal";
    public const LOW = "low";
}
