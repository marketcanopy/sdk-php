<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Numbers\Search;

use Microsoft\Kiota\Abstractions\Enum;

class GetTypeQueryParameterType extends Enum {
    public const LOCAL = "local";
    public const TOLLFREE = "tollfree";
    public const MOBILE = "mobile";
}
