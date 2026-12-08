<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class VoipNumberOrderResult_includedReason extends Enum {
    public const INCLUDED = "included";
    public const TOLL_FREE = "toll_free";
    public const MOBILE = "mobile";
    public const OVER_COST_CAP = "over_cost_cap";
    public const NO_COST_QUOTE = "no_cost_quote";
    public const SETUP_FEE = "setup_fee";
    public const ALLOWANCE_USED = "allowance_used";
}
