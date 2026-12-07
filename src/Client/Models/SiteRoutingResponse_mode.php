<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SiteRoutingResponse_mode extends Enum {
    public const PATH = "path";
    public const DOMAIN = "domain";
    public const HYBRID = "hybrid";
}
