<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class EmailTemplateType extends Enum {
    public const TRANSACTIONAL = "transactional";
    public const NOTIFICATION = "notification";
    public const MARKETING = "marketing";
}
