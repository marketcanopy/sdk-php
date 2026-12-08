<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class DocumentEmailSettings_mode extends Enum {
    public const ATTACH_DOCUMENT = "attach_document";
    public const DOWNLOAD_LINK = "download_link";
}
