<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class VoipNumberOrderResult_status extends Enum {
    public const COMPLETED = "completed";
    public const PENDING = "pending";
    public const FAILED = "failed";
}
