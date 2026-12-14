<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactImportOptions_source extends Enum {
    public const FILE = "file";
    public const PASTE = "paste";
    public const DEVICE = "device";
    public const CONNECTION = "connection";
}
