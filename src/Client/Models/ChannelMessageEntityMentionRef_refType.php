<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChannelMessageEntityMentionRef_refType extends Enum {
    public const LEAD = "lead";
    public const APPLICATION = "application";
    public const CONTACT = "contact";
    public const TICKET = "ticket";
}
