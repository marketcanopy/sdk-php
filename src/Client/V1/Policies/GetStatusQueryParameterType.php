<?php

namespace MarketCanopy\Sdk\Client\V1\Policies;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const PENDING_BIND = "pending_bind";
    public const ACTIVE = "active";
    public const CANCELED = "canceled";
    public const EXPIRED = "expired";
}
