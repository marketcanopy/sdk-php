<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SiteResponse_status extends Enum {
    public const DRAFT = "draft";
    public const PUBLISHED = "published";
    public const DISABLED = "disabled";
    public const ARCHIVED = "archived";
}
