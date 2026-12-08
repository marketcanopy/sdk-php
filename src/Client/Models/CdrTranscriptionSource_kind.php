<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CdrTranscriptionSource_kind extends Enum {
    public const VOICEMAIL = "voicemail";
    public const AGENT_CALL = "agent-call";
    public const LIVE_CALL = "live-call";
    public const MEETING = "meeting";
    public const CALL_AGENT = "call-agent";
}
