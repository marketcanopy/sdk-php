<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class FileResponseDto_uploadType extends Enum {
    public const SIMPLE = "simple";
    public const MULTIPART = "multipart";
}
