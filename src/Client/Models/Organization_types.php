<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Organization_types extends Enum {
    public const PLATFORM_OPERATOR = "platform_operator";
    public const CUSTOMER = "customer";
    public const BUSINESS = "business";
    public const RETAILER = "retailer";
    public const WHOLESALER = "wholesaler";
    public const CARRIER = "carrier";
    public const MGA = "mga";
    public const MGU = "mgu";
    public const PROGRAM_ADMINISTRATOR = "program_administrator";
    public const TPA = "tpa";
    public const FINANCE_COMPANY = "finance_company";
    public const LEAD_SOURCE = "lead_source";
}
