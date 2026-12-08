<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const PENDING_VALIDATION = "pending_validation";
    public const ACTIVE = "active";
    public const SUSPENDED = "suspended";
    public const RELEASED = "released";
}
