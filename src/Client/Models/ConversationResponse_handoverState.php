<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationResponse_handoverState extends Enum {
    public const AI = "ai";
    public const QUEUED = "queued";
    public const HUMAN = "human";
}
