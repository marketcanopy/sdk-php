<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactImportSubscribeOptions_consentSource extends Enum {
    public const FORM_DOUBLE_OPT_IN = "form_double_opt_in";
    public const FORM_SINGLE_OPT_IN = "form_single_opt_in";
    public const IMPORT_ATTESTED = "import_attested";
    public const MANUAL = "manual";
    public const API = "api";
    public const EXISTING_CUSTOMER = "existing_customer";
}
