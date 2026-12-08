<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CreateFirewallRuleDto_type extends Enum {
    public const CONTACT = "contact";
    public const EMAIL = "email";
    public const PHONE = "phone";
    public const IP = "ip";
}
