<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class InitiateUploadResponseDto_uploadType extends Enum {
    public const SIMPLE = "simple";
    public const MULTIPART = "multipart";
}
