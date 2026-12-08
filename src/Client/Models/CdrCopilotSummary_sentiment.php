<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CdrCopilotSummary_sentiment extends Enum {
    public const POSITIVE = "positive";
    public const NEUTRAL = "neutral";
    public const NEGATIVE = "negative";
    public const MIXED = "mixed";
}
