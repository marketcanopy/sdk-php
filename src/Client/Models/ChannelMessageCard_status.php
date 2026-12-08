<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChannelMessageCard_status extends Enum {
    public const QUEUED = "queued";
    public const LIVE = "live";
    public const ENDED = "ended";
}
