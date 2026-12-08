<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Submission_status extends Enum {
    public const DRAFT = "draft";
    public const PENDING = "pending";
    public const SUBMITTED = "submitted";
    public const IN_PROGRESS = "in_progress";
    public const QUOTED = "quoted";
    public const PARTIAL = "partial";
    public const FAILED = "failed";
    public const COMPLETED = "completed";
    public const CANCELED = "canceled";
}
