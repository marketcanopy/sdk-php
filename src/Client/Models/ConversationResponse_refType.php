<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationResponse_refType extends Enum {
    public const CONTACT = "Contact";
    public const LEAD = "Lead";
    public const APPLICATION = "Application";
    public const USER = "User";
    public const CHAT_WIDGET = "ChatWidget";
}
