<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TenDlcBrandOption_identityStatus extends Enum {
    public const UNVERIFIED = "unverified";
    public const SELF_DECLARED = "self_declared";
    public const VERIFIED = "verified";
    public const VETTED = "vetted";
}
