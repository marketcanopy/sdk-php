<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class BlogPostResponse_status extends Enum {
    public const DRAFT = "draft";
    public const SCHEDULED = "scheduled";
    public const PUBLISHED = "published";
    public const ARCHIVED = "archived";
}
