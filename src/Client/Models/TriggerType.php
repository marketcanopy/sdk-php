<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TriggerType extends Enum {
    public const MANUAL = "manual";
    public const EVENT = "event";
    public const SCHEDULE = "schedule";
}
