<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CdrVoipCallerIdSelection_origin extends Enum {
    public const CAMPAIGN = "campaign";
    public const CALL_AS = "call_as";
    public const OUTBOUND_RULE = "outbound_rule";
    public const USER = "user";
    public const ASSIGNED_NUMBER = "assigned_number";
    public const SIP_TRUNK = "sip_trunk";
    public const API_REQUEST = "api_request";
    public const PLATFORM_NUMBER = "platform_number";
    public const NONE = "none";
}
