<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PolicyRenewalWork_stage extends Enum {
    public const NOT_STARTED = "not_started";
    public const IN_PROGRESS = "in_progress";
    public const REMARKETING = "remarketing";
    public const WAITING_ON_CLIENT = "waiting_on_client";
    public const RENEWED = "renewed";
    public const LOST = "lost";
    public const NOT_RENEWING = "not_renewing";
    public const CANCELLATION_PENDING = "cancellation_pending";
    public const CANCELED = "canceled";
}
