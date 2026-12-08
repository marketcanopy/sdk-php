<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class BaseVerbDto_verb extends Enum {
    public const SAY = "say";
    public const PLAY = "play";
    public const GATHER = "gather";
    public const DIAL = "dial";
    public const RECORD = "record";
    public const PAUSE = "pause";
    public const REDIRECT = "redirect";
    public const PARK = "park";
    public const HANGUP = "hangup";
    public const AGENT = "agent";
    public const ENQUEUE = "enqueue";
}
