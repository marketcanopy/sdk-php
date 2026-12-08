<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs\ByRef\Item\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetSessionTypeQueryParameterType extends Enum {
    public const VOICE = "voice";
    public const VIDEO = "video";
    public const BROADCAST = "broadcast";
    public const CONFERENCE = "conference";
    public const SMS = "sms";
}
