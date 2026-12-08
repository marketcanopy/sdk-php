<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Channel_visibility extends Enum {
    public const PRIVATE = "private";
    public const PUBLIC = "public";
    public const ORG_WIDE = "org_wide";
}
