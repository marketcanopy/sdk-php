<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class EmailTemplateVariableDefinition_type extends Enum {
    public const STRING = "string";
    public const NUMBER = "number";
    public const DATE = "date";
    public const CURRENCY = "currency";
    public const BOOLEAN = "boolean";
}
