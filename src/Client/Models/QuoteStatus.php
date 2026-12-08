<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class QuoteStatus extends Enum {
    public const PENDING = "pending";
    public const REFERRED = "referred";
    public const QUOTED = "quoted";
    public const SENT = "sent";
    public const ACCEPTED = "accepted";
    public const DECLINED = "declined";
    public const EXPIRED = "expired";
    public const BOUND = "bound";
    public const SUPERSEDED = "superseded";
    public const VOIDED = "voided";
}
