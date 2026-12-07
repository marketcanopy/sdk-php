<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TaskRun_state extends Enum {
    public const QUEUED = "queued";
    public const WORKING = "working";
    public const NEEDS_INPUT = "needs_input";
    public const FAILED = "failed";
    public const REVIEW = "review";
    public const DONE = "done";
}
