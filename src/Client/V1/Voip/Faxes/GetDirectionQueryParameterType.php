<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Faxes;

use Microsoft\Kiota\Abstractions\Enum;

class GetDirectionQueryParameterType extends Enum {
    public const INBOUND = "inbound";
    public const OUTBOUND = "outbound";
}
