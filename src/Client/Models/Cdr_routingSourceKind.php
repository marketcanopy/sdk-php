<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Cdr_routingSourceKind extends Enum {
    public const MANUAL_OUTBOUND_CALL = "manual-outbound-call";
    public const SAVED_VIEW_DIALER_CALL = "saved-view-dialer-call";
    public const CAMPAIGN_DIALER_CALL = "campaign-dialer-call";
}
