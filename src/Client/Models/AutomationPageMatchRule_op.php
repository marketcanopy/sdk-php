<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class AutomationPageMatchRule_op extends Enum {
    public const EQUALS = "equals";
    public const CONTAINS = "contains";
    public const STARTS_WITH = "startsWith";
    public const REGEX = "regex";
}
