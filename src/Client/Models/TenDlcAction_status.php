<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TenDlcAction_status extends Enum {
    public const DRAFT = "draft";
    public const PENDING = "pending";
    public const REGISTRY = "registry";
    public const CHANGES = "changes";
    public const FAILED = "failed";
    public const REGISTERED = "registered";
    public const SUSPENDED = "suspended";
    public const MNO = "mno";
    public const ACTIVE = "active";
    public const EXPIRED = "expired";
}
