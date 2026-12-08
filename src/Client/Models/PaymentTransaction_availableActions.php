<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PaymentTransaction_availableActions extends Enum {
    public const REFUND = "refund";
    public const CAPTURE = "capture";
    public const VOID = "void";
    public const RESEND_RECEIPT = "resend_receipt";
}
