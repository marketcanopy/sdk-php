<?php

namespace MarketCanopy\Sdk\Client\V1\Firewall\Rules;

use Microsoft\Kiota\Abstractions\Enum;

class GetDirectionQueryParameterType extends Enum {
    public const INBOUND = "inbound";
    public const OUTBOUND = "outbound";
    public const BOTH = "both";
}
