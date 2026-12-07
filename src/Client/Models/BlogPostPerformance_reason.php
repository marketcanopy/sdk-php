<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class BlogPostPerformance_reason extends Enum {
    public const NO_MARKETING_SITE = "no-marketing-site";
    public const SEARCH_CONSOLE_NOT_CONNECTED = "search-console-not-connected";
    public const HOST_NOT_COVERED = "host-not-covered";
    public const NO_PAGE_DATA = "no-page-data";
    public const NOT_PUBLISHED = "not-published";
}
