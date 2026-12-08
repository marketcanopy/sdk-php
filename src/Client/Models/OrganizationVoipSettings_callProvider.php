<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class OrganizationVoipSettings_callProvider extends Enum {
    public const TWILIO = "twilio";
    public const FREESWITCH = "freeswitch";
}
