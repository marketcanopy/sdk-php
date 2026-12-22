<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PaymentTransaction_refType extends Enum {
    public const QUOTE = "quote";
    public const ORDER = "order";
    public const POLICY = "policy";
    public const PAYMENT_PLAN = "payment_plan";
    public const INVOICE = "invoice";
    public const SITE_CHECKOUT = "site_checkout";
}
