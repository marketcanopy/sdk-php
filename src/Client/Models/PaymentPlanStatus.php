<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PaymentPlanStatus extends Enum {
    public const PENDING = "pending";
    public const AWAITING_PFA_SIGNATURE = "awaiting_pfa_signature";
    public const AWAITING_DOWN_PAYMENT = "awaiting_down_payment";
    public const AWAITING_FIRST_CHARGE = "awaiting_first_charge";
    public const COMPLETED = "completed";
    public const REFUNDED = "refunded";
}
