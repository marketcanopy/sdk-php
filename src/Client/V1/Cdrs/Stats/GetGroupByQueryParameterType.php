<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs\Stats;

use Microsoft\Kiota\Abstractions\Enum;

class GetGroupByQueryParameterType extends Enum {
    public const DAY = "day";
    public const WEEK = "week";
    public const MONTH = "month";
    public const USER = "user";
}
