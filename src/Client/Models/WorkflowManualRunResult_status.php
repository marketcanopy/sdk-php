<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class WorkflowManualRunResult_status extends Enum {
    public const PENDING = "pending";
    public const RUNNING = "running";
    public const COMPLETED = "completed";
    public const FAILED = "failed";
    public const CANCELED = "canceled";
}
