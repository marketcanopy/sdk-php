<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TenDlcBrandCampaignSummary_status extends Enum {
    public const DRAFT = "draft";
    public const PENDING = "pending";
    public const MNO = "mno";
    public const CHANGES = "changes";
    public const FAILED = "failed";
    public const ACTIVE = "active";
    public const EXPIRED = "expired";
    public const SUSPENDED = "suspended";
}
