<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SiteActorResponse_kind extends Enum {
    public const USER = "user";
    public const AGENT = "agent";
    public const SYSTEM = "system";
}
