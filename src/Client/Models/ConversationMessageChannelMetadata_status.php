<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationMessageChannelMetadata_status extends Enum {
    public const PENDING = "pending";
    public const QUEUED = "queued";
    public const SENT = "sent";
    public const DELIVERED = "delivered";
    public const FAILED = "failed";
    public const UNDELIVERED = "undelivered";
}
