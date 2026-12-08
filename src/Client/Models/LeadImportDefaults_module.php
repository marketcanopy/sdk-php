<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class LeadImportDefaults_module extends Enum {
    public const INSURANCE = "insurance";
    public const DEALER = "dealer";
    public const VOIP = "voip";
    public const CORE = "core";
    public const NOTARY = "notary";
    public const CRM = "crm";
    public const MARKETING = "marketing";
}
