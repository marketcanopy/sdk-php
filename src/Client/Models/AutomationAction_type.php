<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class AutomationAction_type extends Enum {
    public const PILLS = "pills";
    public const PROACTIVE_MESSAGE = "proactive_message";
    public const ROUTE = "route";
    public const SHOW_ARTICLE = "show_article";
    public const COLLECT_INFO = "collect_info";
}
