<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class RecordImportPreview_status extends Enum {
    public const PREVIEWED = "previewed";
    public const QUEUED = "queued";
    public const RUNNING = "running";
    public const COMPLETED = "completed";
    public const COMPLETED_WITH_ERRORS = "completed-with-errors";
    public const FAILED = "failed";
}
