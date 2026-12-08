<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CarrierAppointmentFulfillmentMode extends Enum {
    public const NONE = "none";
    public const API = "api";
    public const FIXED = "fixed";
    public const MANUAL = "manual";
    public const FORMULA = "formula";
    public const BROWSER = "browser";
}
