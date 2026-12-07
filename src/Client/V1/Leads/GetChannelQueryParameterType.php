<?php

namespace MarketCanopy\Sdk\Client\V1\Leads;

use Microsoft\Kiota\Abstractions\Enum;

class GetChannelQueryParameterType extends Enum {
    public const WEBSITE = "website";
    public const EMBED = "embed";
    public const REFERRAL = "referral";
    public const API = "api";
    public const MANUAL = "manual";
    public const IMPORT = "import";
    public const DIRECT_APPLICATION = "direct_application";
    public const SMS_INBOUND = "sms_inbound";
    public const CHAT = "chat";
}
