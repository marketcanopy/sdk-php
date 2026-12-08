<?php

namespace MarketCanopy\Sdk\Client\V1\CannedMessages;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const DRAFT = "draft";
    public const ACTIVE = "active";
    public const ARCHIVED = "archived";
}
