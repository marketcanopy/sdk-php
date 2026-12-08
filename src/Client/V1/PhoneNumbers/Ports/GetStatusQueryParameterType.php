<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const DRAFT = "draft";
    public const PENDING = "pending";
    public const CHANGES = "changes";
    public const FAILED = "failed";
    public const PROCESSING = "processing";
    public const ACTION_REQUIRED = "action_required";
    public const COMPLETED = "completed";
    public const CANCELED = "canceled";
}
