<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationTicketResponse_channelOfOrigin extends Enum {
    public const SMS = "sms";
    public const LIVECHAT = "livechat";
    public const EMAIL = "email";
    public const MESSAGING = "messaging";
    public const COMMENT = "comment";
}
