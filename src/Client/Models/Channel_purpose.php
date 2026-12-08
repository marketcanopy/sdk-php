<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Channel_purpose extends Enum {
    public const TEAM = "team";
    public const CONFERENCE = "conference";
    public const CONFERENCE_BREAKOUT = "conference_breakout";
    public const CONFERENCE_PRIVATE = "conference_private";
    public const PROJECT = "project";
}
