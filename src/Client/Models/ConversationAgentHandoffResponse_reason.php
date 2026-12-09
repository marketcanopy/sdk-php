<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationAgentHandoffResponse_reason extends Enum {
    public const STAFF_REPLIED = "staff_replied";
    public const WANTS_PERSON = "wants_person";
    public const OPT_OUT = "opt_out";
    public const OPTED_OUT = "opted_out";
    public const SENDER_UNREGISTERED = "sender_unregistered";
    public const APPROVAL_EXPIRED = "approval_expired";
    public const SEND_FAILED = "send_failed";
}
