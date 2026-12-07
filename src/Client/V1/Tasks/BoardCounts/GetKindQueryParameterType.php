<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\BoardCounts;

use Microsoft\Kiota\Abstractions\Enum;

class GetKindQueryParameterType extends Enum {
    public const TASK = "task";
    public const EPIC = "epic";
}
