<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class DomainVerificationRecordDto_matchMode extends Enum {
    public const EXACT = "exact";
    public const CONTAINS = "contains";
}
