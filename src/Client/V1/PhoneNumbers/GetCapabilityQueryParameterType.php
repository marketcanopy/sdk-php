<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers;

use Microsoft\Kiota\Abstractions\Enum;

class GetCapabilityQueryParameterType extends Enum {
    public const VOICE = "voice";
    public const SMS_INBOUND = "smsInbound";
    public const SMS_OUTBOUND_A2P = "smsOutboundA2p";
    public const SMS_OUTBOUND_P2P = "smsOutboundP2p";
    public const MMS = "mms";
    public const FAX = "fax";
    public const SMS_OUTBOUND = "smsOutbound";
}
