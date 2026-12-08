<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Cdr_sessionType extends Enum {
    public const VOICE = "voice";
    public const VIDEO = "video";
    public const BROADCAST = "broadcast";
    public const CONFERENCE = "conference";
    public const SMS = "sms";
}
