<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ApplicationNextStepAction extends Enum {
    public const CALL = "call";
    public const WRITE = "write";
    public const QUOTE = "quote";
}
