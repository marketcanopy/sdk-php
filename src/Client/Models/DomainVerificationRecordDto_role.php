<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class DomainVerificationRecordDto_role extends Enum {
    public const OWNERSHIP = "ownership";
    public const ROUTING = "routing";
    public const DKIM = "dkim";
    public const SPF = "spf";
    public const MAILFROM = "mailfrom";
    public const DMARC = "dmarc";
    public const PROVIDER_OWNERSHIP = "provider_ownership";
    public const RECOMMENDED = "recommended";
}
