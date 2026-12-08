<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Campaigns;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const DRAFT = "draft";
    public const PENDING = "pending";
    public const MNO = "mno";
    public const CHANGES = "changes";
    public const FAILED = "failed";
    public const ACTIVE = "active";
    public const EXPIRED = "expired";
    public const SUSPENDED = "suspended";
}
