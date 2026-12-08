<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CallScriptRun_status extends Enum {
    public const RUNNING = "running";
    public const COMPLETED = "completed";
}
