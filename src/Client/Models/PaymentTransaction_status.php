<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PaymentTransaction_status extends Enum {
    public const PENDING = "pending";
    public const PROCESSING = "processing";
    public const AUTHORIZED = "authorized";
    public const SUCCEEDED = "succeeded";
    public const FAILED = "failed";
    public const CANCELED = "canceled";
    public const REFUNDED = "refunded";
    public const SUPERSEDED = "superseded";
}
