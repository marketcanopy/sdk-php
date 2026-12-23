<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationTriage_status extends Enum {
    public const SUGGESTED = "suggested";
    public const APPLIED = "applied";
    public const ACCEPTED = "accepted";
    public const DISMISSED = "dismissed";
    public const NO_ANSWER = "no_answer";
}
