<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class UpdateTaskDto_kind extends Enum {
    public const TASK = "task";
    public const EPIC = "epic";
}
