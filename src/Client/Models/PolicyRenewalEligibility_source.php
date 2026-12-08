<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PolicyRenewalEligibility_source extends Enum {
    public const PRODUCT_INELIGIBLE = "product_ineligible";
    public const CUSTOMER_OPT_IN = "customer_opt_in";
    public const CUSTOMER_OPT_OUT = "customer_opt_out";
    public const ADMIN_OVERRIDE = "admin_override";
}
