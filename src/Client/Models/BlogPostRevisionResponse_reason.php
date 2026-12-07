<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class BlogPostRevisionResponse_reason extends Enum {
    public const PUBLISH = "publish";
    public const AGENT_WRITE = "agent_write";
    public const RESTORE = "restore";
    public const SLUG_CHANGE = "slug_change";
}
