<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PhoneNumberVoipDestinationInput_type extends Enum {
    public const WEBHOOK = "webhook";
    public const AGENT = "agent";
    public const MENU = "menu";
    public const FORWARD = "forward";
    public const VOICEMAIL = "voicemail";
    public const ANNOUNCEMENT = "announcement";
    public const ENDPOINT = "endpoint";
    public const NUMBER = "number";
    public const SCHEDULE = "schedule";
    public const PARK = "park";
    public const HANGUP = "hangup";
    public const USER = "user";
    public const INBOUNDRULE = "inboundrule";
    public const SIPTRUNK = "siptrunk";
    public const QUEUE = "queue";
    public const MEETING = "meeting";
    public const FAX = "fax";
}
