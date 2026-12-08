<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TermFinancingEsign_status extends Enum {
    public const NOT_STARTED = "not_started";
    public const AGENT_PENDING = "agent_pending";
    public const INSURED_PENDING = "insured_pending";
    public const SIGNED = "signed";
}
