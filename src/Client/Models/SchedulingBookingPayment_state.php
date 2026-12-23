<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SchedulingBookingPayment_state extends Enum {
    public const UNPAID = "unpaid";
    public const CARD_SAVED = "card_saved";
    public const DEPOSIT_PAID = "deposit_paid";
    public const PAID = "paid";
    public const REFUNDED = "refunded";
}
