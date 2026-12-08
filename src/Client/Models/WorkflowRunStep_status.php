<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class WorkflowRunStep_status extends Enum {
    public const PENDING = "pending";
    public const RUNNING = "running";
    public const WAITING = "waiting";
    public const COMPLETED = "completed";
    public const SKIPPED = "skipped";
    public const FAILED = "failed";
}
