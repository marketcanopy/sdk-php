<?php

namespace MarketCanopy\Sdk\Client\V1\Reports\Conversations;

use Microsoft\Kiota\Abstractions\Enum;

class GetGranularityQueryParameterType extends Enum {
    public const HOUR = "hour";
    public const DAY = "day";
    public const WEEK = "week";
    public const MONTH = "month";
}
