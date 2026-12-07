<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Task_priority extends Enum {
    public const LOW = "low";
    public const NORMAL = "normal";
    public const HIGH = "high";
    public const URGENT = "urgent";
}
