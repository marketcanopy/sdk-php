<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations;

use Microsoft\Kiota\Abstractions\Enum;

class GetSortByQueryParameterType extends Enum {
    public const LAST_MESSAGE_AT = "lastMessageAt";
    public const PRIORITY = "priority";
}
