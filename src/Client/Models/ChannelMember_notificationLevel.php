<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChannelMember_notificationLevel extends Enum {
    public const ALL = "all";
    public const MENTIONS = "mentions";
    public const NONE = "none";
}
