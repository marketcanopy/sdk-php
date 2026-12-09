<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationMessageAddress_type extends Enum {
    public const PHONE = "phone";
    public const EMAIL = "email";
    public const MESSAGING = "messaging";
}
