<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs;

use Microsoft\Kiota\Abstractions\Enum;

class GetExecutionModeQueryParameterType extends Enum {
    public const LIVE = "live";
    public const TEST = "test";
}
