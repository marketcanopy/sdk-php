<?php

namespace MarketCanopy\Sdk\Client\V1\Stages;

use Microsoft\Kiota\Abstractions\Enum;

class GetCategoryQueryParameterType extends Enum {
    public const OPEN = "open";
    public const ACTIVE = "active";
    public const CLOSED = "closed";
}
