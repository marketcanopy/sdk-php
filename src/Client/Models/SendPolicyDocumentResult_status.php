<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SendPolicyDocumentResult_status extends Enum {
    public const QUEUED = "queued";
    public const SUPPRESSED = "suppressed";
}
