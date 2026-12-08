<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class FieldSetConditionRuleDto_applyTo extends Enum {
    public const EACH = "each";
    public const ANY = "any";
    public const ALL = "all";
}
