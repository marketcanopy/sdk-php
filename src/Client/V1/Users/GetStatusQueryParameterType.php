<?php

namespace MarketCanopy\Sdk\Client\V1\Users;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const ACTIVE = "active";
    public const DISABLED = "disabled";
    public const PENDING = "pending";
}
