<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class RenewalFollowUpFilter extends Enum {
    public const DUE = "due";
    public const SNOOZED = "snoozed";
}
