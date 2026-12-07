<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Counts;

use Microsoft\Kiota\Abstractions\Enum;

class GetPriorityQueryParameterType extends Enum {
    public const URGENT = "urgent";
    public const NORMAL = "normal";
    public const LOW = "low";
}
