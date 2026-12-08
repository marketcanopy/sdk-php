<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TeamFallbackResponse_kind extends Enum {
    public const QUEUE = "queue";
    public const CAPTURE_EMAIL = "captureEmail";
    public const TEAM = "team";
}
