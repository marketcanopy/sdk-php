<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SiteResponse_siteType extends Enum {
    public const SAAS = "saas";
    public const AGENCY = "agency";
    public const SURETY = "surety";
    public const AGENT = "agent";
    public const MGA = "mga";
    public const LEAD_SOURCE = "lead_source";
    public const SELF_HOSTED = "self_hosted";
    public const VEHICLE_TITLE_BOND = "vehicle-title-bond";
    public const AUTO_DEALERS_BOND = "auto-dealers-bond";
    public const CONTRACT_BONDS = "contract-bonds";
    public const INSURANCE = "insurance";
}
