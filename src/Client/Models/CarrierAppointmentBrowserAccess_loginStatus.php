<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CarrierAppointmentBrowserAccess_loginStatus extends Enum {
    public const UNVERIFIED = "unverified";
    public const VERIFIED = "verified";
    public const FAILED = "failed";
}
