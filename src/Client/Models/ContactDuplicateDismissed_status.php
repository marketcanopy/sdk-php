<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactDuplicateDismissed_status extends Enum {
    public const OPEN = "open";
    public const DISMISSED = "dismissed";
    public const MERGED = "merged";
    public const CLOSED = "closed";
}
