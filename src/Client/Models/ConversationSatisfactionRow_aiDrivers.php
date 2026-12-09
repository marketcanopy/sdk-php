<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationSatisfactionRow_aiDrivers extends Enum {
    public const RESOLVED = "resolved";
    public const UNRESOLVED = "unresolved";
    public const FAST_RESPONSE = "fast_response";
    public const SLOW_RESPONSE = "slow_response";
    public const REPEATED_CONTACT = "repeated_contact";
    public const AGENT_TONE = "agent_tone";
    public const CUSTOMER_FRUSTRATED = "customer_frustrated";
    public const AI_MISUNDERSTOOD = "ai_misunderstood";
    public const HANDOFF_DELAY = "handoff_delay";
}
