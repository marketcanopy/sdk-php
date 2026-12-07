<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\UnreadCount;

use Microsoft\Kiota\Abstractions\Enum;

class GetAggregateForQueryParameterType extends Enum {
    public const LEAD = "Lead";
    public const APPLICATION = "Application";
    public const POLICY = "Policy";
}
