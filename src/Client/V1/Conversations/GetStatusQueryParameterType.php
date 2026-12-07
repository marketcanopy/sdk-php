<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const OPEN = "open";
    public const CLOSED = "closed";
}
