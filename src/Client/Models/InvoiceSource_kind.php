<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class InvoiceSource_kind extends Enum {
    public const COMMERCE_BILLING_OPERATION = "commerce_billing_operation";
    public const BILLING_RUN = "billing_run";
}
