<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\UnreadCount;

use Microsoft\Kiota\Abstractions\Enum;

class GetScopeQueryParameterType extends Enum {
    public const ORGANIZATION = "organization";
    public const ENTITY = "entity";
}
