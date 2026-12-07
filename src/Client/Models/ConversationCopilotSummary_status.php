<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationCopilotSummary_status extends Enum {
    public const FRESH = "fresh";
    public const STALE = "stale";
    public const GENERATING = "generating";
    public const ERROR = "error";
}
