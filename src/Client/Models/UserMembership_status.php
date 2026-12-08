<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class UserMembership_status extends Enum {
    public const INVITED = "invited";
    public const ACTIVE = "active";
    public const SUSPENDED = "suspended";
    public const REVOKED = "revoked";
    public const DECLINED = "declined";
}
