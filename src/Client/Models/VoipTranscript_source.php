<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class VoipTranscript_source extends Enum {
    public const AGENT_CALL = "agent-call";
    public const LIVE_CALL = "live-call";
    public const MEETING = "meeting";
}
