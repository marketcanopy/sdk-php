<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\BoardCounts;

use Microsoft\Kiota\Abstractions\Enum;

class GetVisibilityQueryParameterType extends Enum {
    public const PRIVATE = "private";
    public const ORGANIZATION = "organization";
}
