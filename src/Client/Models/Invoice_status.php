<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Invoice_status extends Enum {
    public const DRAFT = "draft";
    public const OPEN = "open";
    public const PARTIALLY_PAID = "partially_paid";
    public const PAID = "paid";
    public const VOID = "void";
    public const REFUNDED = "refunded";
}
