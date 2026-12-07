<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SiteConsentResponse_mode extends Enum {
    public const OFF = "off";
    public const NOTICE = "notice";
    public const OPT_IN = "opt-in";
}
