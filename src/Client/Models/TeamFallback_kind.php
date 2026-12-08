<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TeamFallback_kind extends Enum {
    public const QUEUE = "queue";
    public const CAPTURE_EMAIL = "captureEmail";
    public const TEAM = "team";
}
