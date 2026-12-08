<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class FileResponseDto_status extends Enum {
    public const PENDING = "pending";
    public const UPLOADING = "uploading";
    public const COMPLETED = "completed";
    public const FAILED = "failed";
    public const DELETED = "deleted";
}
