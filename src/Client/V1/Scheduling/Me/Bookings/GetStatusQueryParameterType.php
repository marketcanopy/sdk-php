<?php

namespace MarketCanopy\Sdk\Client\V1\Scheduling\Me\Bookings;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const UPCOMING = "upcoming";
    public const UNCONFIRMED = "unconfirmed";
    public const RECURRING = "recurring";
    public const PAST = "past";
    public const CANCELLED = "cancelled";
}
