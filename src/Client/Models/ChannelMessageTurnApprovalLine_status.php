<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChannelMessageTurnApprovalLine_status extends Enum {
    public const PENDING = "pending";
    public const APPROVED = "approved";
    public const REJECTED = "rejected";
    public const EXPIRED = "expired";
    public const EXECUTED = "executed";
}
