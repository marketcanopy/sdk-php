<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class AutomationPillsAction_source extends Enum {
    public const STATIC = "static";
    public const AI = "ai";
    public const AI_WITH_STATIC_FALLBACK = "ai_with_static_fallback";
}
