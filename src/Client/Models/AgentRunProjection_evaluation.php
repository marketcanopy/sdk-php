<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class AgentRunProjection_evaluation extends Enum {
    public const UNEVALUATED = "unevaluated";
    public const PENDING = "pending";
    public const RUNNING = "running";
    public const COMPLETE = "complete";
    public const FAILED = "failed";
}
