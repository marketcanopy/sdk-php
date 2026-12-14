<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactListJob_kind extends Enum {
    public const BULK = "bulk";
    public const EXPORT = "export";
}
