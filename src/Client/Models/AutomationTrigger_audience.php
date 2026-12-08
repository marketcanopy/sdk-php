<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class AutomationTrigger_audience extends Enum {
    public const ANY = "any";
    public const ANONYMOUS = "anonymous";
    public const KNOWN_CONTACT = "known_contact";
}
