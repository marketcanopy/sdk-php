<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs\ByRef\Item\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetEvaluationQueryParameterType extends Enum {
    public const UNEVALUATED = "unevaluated";
    public const PENDING = "pending";
    public const RUNNING = "running";
    public const COMPLETE = "complete";
    public const FAILED = "failed";
}
