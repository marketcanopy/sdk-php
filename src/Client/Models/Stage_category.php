<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Stage_category extends Enum {
    public const OPEN = "open";
    public const ACTIVE = "active";
    public const CLOSED = "closed";
}
