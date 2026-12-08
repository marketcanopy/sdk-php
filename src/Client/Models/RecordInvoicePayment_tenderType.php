<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class RecordInvoicePayment_tenderType extends Enum {
    public const CHECK = "check";
    public const WIRE = "wire";
    public const ACH = "ach";
    public const CASH = "cash";
    public const OTHER = "other";
}
