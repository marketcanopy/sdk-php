<?php

namespace MarketCanopy\Sdk\Client\V1\AutomationRules\Stats;

use Microsoft\Kiota\Abstractions\Enum;

class GetGroupByQueryParameterType extends Enum {
    public const DAY = "day";
    public const WEEK = "week";
    public const MONTH = "month";
}
