<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs\ByRef\Item\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetDirectionQueryParameterType extends Enum {
    public const INBOUND = "inbound";
    public const OUTBOUND = "outbound";
}
