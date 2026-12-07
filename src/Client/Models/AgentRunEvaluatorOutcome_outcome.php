<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class AgentRunEvaluatorOutcome_outcome extends Enum {
    public const PASSED = "passed";
    public const FAILED = "failed";
    public const NOT_APPLICABLE = "not_applicable";
    public const UNCERTAIN = "uncertain";
}
