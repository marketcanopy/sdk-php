<?php

namespace MarketCanopy\Sdk\Client\V1\Policies\Item\Payments;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const PENDING = "pending";
    public const PROCESSING = "processing";
    public const AUTHORIZED = "authorized";
    public const SUCCEEDED = "succeeded";
    public const FAILED = "failed";
    public const CANCELED = "canceled";
    public const REFUNDED = "refunded";
    public const SUPERSEDED = "superseded";
}
