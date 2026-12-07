<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class AgentRunProjection_summaryOutcome extends Enum {
    public const PASSED = "passed";
    public const FAILED = "failed";
    public const NOT_APPLICABLE = "not_applicable";
    public const UNCERTAIN = "uncertain";
    public const PENDING = "pending";
}
