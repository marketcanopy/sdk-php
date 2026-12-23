<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class LeadPayment_status extends Enum {
    public const UNPAID = "unpaid";
    public const PROCESSING = "processing";
    public const HELD = "held";
    public const PAID = "paid";
    public const REFUNDED = "refunded";
    public const RELEASED = "released";
}
