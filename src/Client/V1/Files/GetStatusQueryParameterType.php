<?php

namespace MarketCanopy\Sdk\Client\V1\Files;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const PENDING = "pending";
    public const UPLOADING = "uploading";
    public const COMPLETED = "completed";
    public const FAILED = "failed";
    public const DELETED = "deleted";
}
