<?php

namespace MarketCanopy\Sdk\Client\V1\Firewall\Rules;

use Microsoft\Kiota\Abstractions\Enum;

class GetTypeQueryParameterType extends Enum {
    public const CONTACT = "contact";
    public const EMAIL = "email";
    public const PHONE = "phone";
    public const IP = "ip";
}
