<?php

namespace MarketCanopy\Sdk\Client\V1\Policies\Item\Payments;

use Microsoft\Kiota\Abstractions\Enum;

class GetTypeQueryParameterType extends Enum {
    public const PAYMENT = "payment";
    public const REFUND = "refund";
}
