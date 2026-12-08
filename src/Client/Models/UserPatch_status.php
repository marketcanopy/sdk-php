<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class UserPatch_status extends Enum {
    public const ACTIVE = "active";
    public const DISABLED = "disabled";
    public const PENDING = "pending";
}
