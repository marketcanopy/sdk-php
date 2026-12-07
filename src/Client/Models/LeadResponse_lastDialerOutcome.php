<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class LeadResponse_lastDialerOutcome extends Enum {
    public const CONNECTED = "connected";
    public const NO_ANSWER = "no-answer";
    public const BUSY = "busy";
    public const FAILED = "failed";
    public const SKIPPED = "skipped";
    public const VOICEMAIL = "voicemail";
    public const CANCELED = "canceled";
}
