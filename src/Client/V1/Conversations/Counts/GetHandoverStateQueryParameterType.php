<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Counts;

use Microsoft\Kiota\Abstractions\Enum;

class GetHandoverStateQueryParameterType extends Enum {
    public const AI = "ai";
    public const QUEUED = "queued";
    public const HUMAN = "human";
}
