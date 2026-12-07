<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChatUiBlockDoc_type extends Enum {
    public const FORM = "form";
    public const QUICK_REPLIES = "quick_replies";
    public const LINKS = "links";
    public const ARTICLE_LINKS = "article_links";
}
