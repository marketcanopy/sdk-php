<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations;

use Microsoft\Kiota\Abstractions\Enum;

class GetEvaluatorOutcomeQueryParameterType extends Enum {
    public const PASSED = "passed";
    public const FAILED = "failed";
    public const NOT_APPLICABLE = "not_applicable";
    public const UNCERTAIN = "uncertain";
}
