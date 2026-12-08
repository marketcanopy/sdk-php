<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TeamResponse_assignmentStrategy extends Enum {
    public const ROUND_ROBIN = "round_robin";
    public const BALANCED = "balanced";
    public const MANUAL = "manual";
}
