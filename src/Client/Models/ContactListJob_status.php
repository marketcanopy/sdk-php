<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactListJob_status extends Enum {
    public const QUEUED = "queued";
    public const RUNNING = "running";
    public const COMPLETED = "completed";
    public const FAILED = "failed";
}
