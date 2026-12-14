<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactTimelineItem_direction extends Enum {
    public const INBOUND = "inbound";
    public const OUTBOUND = "outbound";
    public const INTERNAL = "internal";
}
