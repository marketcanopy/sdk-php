<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChannelMemberAgentTriggerConfig_triggerMode extends Enum {
    public const MENTION = "mention";
    public const ALL_MESSAGES = "all_messages";
    public const KEYWORDS = "keywords";
}
