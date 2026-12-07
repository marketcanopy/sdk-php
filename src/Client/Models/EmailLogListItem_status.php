<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class EmailLogListItem_status extends Enum {
    public const QUEUED = "queued";
    public const SENDING = "sending";
    public const SENT = "sent";
    public const DELIVERED = "delivered";
    public const BOUNCED = "bounced";
    public const COMPLAINED = "complained";
    public const FAILED = "failed";
    public const SUPPRESSED = "suppressed";
}
