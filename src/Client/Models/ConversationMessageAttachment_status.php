<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationMessageAttachment_status extends Enum {
    public const PENDING = "pending";
    public const READY = "ready";
    public const FAILED = "failed";
}
