<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class VoipCallAgentTranscriptLine_speaker extends Enum {
    public const CALLER = "caller";
    public const OWNER = "owner";
    public const AGENT = "agent";
    public const PARTICIPANT = "participant";
}
