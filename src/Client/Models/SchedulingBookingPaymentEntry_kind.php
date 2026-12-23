<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SchedulingBookingPaymentEntry_kind extends Enum {
    public const DEPOSIT = "deposit";
    public const FULL = "full";
    public const BALANCE = "balance";
    public const MANUAL = "manual";
    public const NO_SHOW_FEE = "no_show_fee";
}
