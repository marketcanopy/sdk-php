<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SkippedTicketAction_action extends Enum {
    public const PRIORITY = "priority";
    public const ASSIGNEE = "assignee";
    public const TYPE = "type";
    public const TAGS = "tags";
    public const STATUS = "status";
}
