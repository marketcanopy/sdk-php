<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ActivityListItem_status extends Enum {
    public const DRAFT = "draft";
    public const ACTIVE = "active";
    public const ARCHIVED = "archived";
}
