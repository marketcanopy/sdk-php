<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs\ByRef\Item\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetAgentOutcomeQueryParameterType extends Enum {
    public const PASSED = "passed";
    public const FAILED = "failed";
    public const NOT_APPLICABLE = "not_applicable";
    public const UNCERTAIN = "uncertain";
    public const PENDING = "pending";
}
