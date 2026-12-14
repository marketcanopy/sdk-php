<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class RecordImportPreviewError_category extends Enum {
    public const DUPLICATE = "duplicate";
    public const INVALID = "invalid";
    public const CONFIGURATION = "configuration";
    public const CAMPAIGN_MEMBERSHIP = "campaign-membership";
    public const TRANSIENT = "transient";
    public const INTERNAL = "internal";
}
