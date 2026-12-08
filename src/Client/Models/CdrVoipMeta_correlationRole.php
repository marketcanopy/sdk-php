<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CdrVoipMeta_correlationRole extends Enum {
    public const ON_NET_ORIGINATING = "on-net-originating";
    public const ON_NET_DESTINATION = "on-net-destination";
}
