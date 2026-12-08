<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CdrCnamMeta_funding extends Enum {
    public const ENTITLEMENT = "entitlement";
    public const ALLOWANCE = "allowance";
    public const PLATFORM = "platform";
    public const WALLET = "wallet";
}
