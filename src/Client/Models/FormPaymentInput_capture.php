<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class FormPaymentInput_capture extends Enum {
    public const NOW = "now";
    public const ON_ACCEPT = "on_accept";
}
