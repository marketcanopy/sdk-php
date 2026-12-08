<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class VoipAvailableNumber_addressRequirement extends Enum {
    public const NONE = "none";
    public const WORLDWIDE = "worldwide";
    public const COUNTRY = "country";
    public const AREA = "area";
    public const CITY = "city";
}
