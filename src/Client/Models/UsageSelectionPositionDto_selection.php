<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class UsageSelectionPositionDto_selection extends Enum {
    public const AUTO = "auto";
    public const PINNED = "pinned";
    public const FIXED = "fixed";
    public const BYOK = "byok";
}
