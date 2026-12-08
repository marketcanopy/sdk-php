<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChannelMemberAgentTriggerConfig_respondTo extends Enum {
    public const MEMBERS = "members";
    public const OWNER = "owner";
    public const ALLOWLIST = "allowlist";
}
