<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CannedMessageActionsInput_setStatus extends Enum {
    public const NEW = "new";
    public const OPEN = "open";
    public const PENDING = "pending";
    public const ON_HOLD = "on_hold";
    public const SOLVED = "solved";
    public const CLOSED = "closed";
}
