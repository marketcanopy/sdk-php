<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactSourceSync_status extends Enum {
    public const IDLE = "idle";
    public const QUEUED = "queued";
    public const RUNNING = "running";
    public const FAILED = "failed";
}
