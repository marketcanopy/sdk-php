<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Organization_ownershipState extends Enum {
    public const PENDING_CLAIM = "pending_claim";
    public const CLAIMED = "claimed";
}
