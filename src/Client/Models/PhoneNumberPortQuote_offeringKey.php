<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PhoneNumberPortQuote_offeringKey extends Enum {
    public const US_LOCAL = "usLocal";
    public const US_TOLL_FREE = "usTollFree";
    public const US_MOBILE = "usMobile";
    public const INTERNATIONAL_LOCAL = "internationalLocal";
    public const INTERNATIONAL_TOLL_FREE = "internationalTollFree";
    public const INTERNATIONAL_MOBILE = "internationalMobile";
}
