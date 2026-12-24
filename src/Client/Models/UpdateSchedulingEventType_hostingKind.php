<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class UpdateSchedulingEventType_hostingKind extends Enum {
    public const MARKET_CANOPY = "market_canopy";
    public const CAL_CONFERENCING = "cal_conferencing";
    public const IN_PERSON = "in_person";
    public const PHONE = "phone";
}
