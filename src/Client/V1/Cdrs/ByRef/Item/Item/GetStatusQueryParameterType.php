<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs\ByRef\Item\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const PENDING = "pending";
    public const INITIATING = "initiating";
    public const QUEUED = "queued";
    public const RINGING = "ringing";
    public const IN_PROGRESS = "in-progress";
    public const COMPLETED = "completed";
    public const FAILED = "failed";
    public const BUSY = "busy";
    public const NO_ANSWER = "no-answer";
    public const CANCELED = "canceled";
    public const EXPIRED = "expired";
}
