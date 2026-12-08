<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class UpdateField_sensitivity extends Enum {
    public const PUBLIC = "public";
    public const STANDARD = "standard";
    public const PII = "pii";
    public const SENSITIVE = "sensitive";
}
