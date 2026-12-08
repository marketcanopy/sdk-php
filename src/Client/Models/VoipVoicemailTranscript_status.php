<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class VoipVoicemailTranscript_status extends Enum {
    public const DISABLED = "disabled";
    public const UNCONFIGURED = "unconfigured";
    public const PENDING = "pending";
    public const COMPLETED = "completed";
    public const FAILED = "failed";
}
