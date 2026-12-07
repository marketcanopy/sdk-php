<?php

namespace MarketCanopy\Sdk\Client\V1\Stages\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetModuleQueryParameterType extends Enum {
    public const INSURANCE = "insurance";
    public const DEALER = "dealer";
    public const VOIP = "voip";
    public const CORE = "core";
    public const NOTARY = "notary";
    public const CRM = "crm";
    public const MARKETING = "marketing";
}
