<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ConversationMessageVoiceMetadata_transcriptionStatus extends Enum {
    public const PENDING = "pending";
    public const COMPLETED = "completed";
    public const EMPTY = "empty";
    public const FAILED = "failed";
    public const UNCONFIGURED = "unconfigured";
    public const DURATION_EXCEEDED = "duration_exceeded";
}
