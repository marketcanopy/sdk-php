<?php

namespace MarketCanopy\Sdk\Client\V1\Invoices;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const DRAFT = "draft";
    public const OPEN = "open";
    public const PARTIALLY_PAID = "partially_paid";
    public const PAID = "paid";
    public const VOID = "void";
    public const REFUNDED = "refunded";
}
