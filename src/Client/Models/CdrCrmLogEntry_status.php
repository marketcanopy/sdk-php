<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CdrCrmLogEntry_status extends Enum {
    public const LOGGED = "logged";
    public const FAILED = "failed";
}
