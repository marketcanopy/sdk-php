<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Organization_entityType extends Enum {
    public const SOLE_PROPRIETORSHIP = "sole_proprietorship";
    public const PARTNERSHIP = "partnership";
    public const LP = "lp";
    public const LLP = "llp";
    public const LLC = "llc";
    public const CORPORATION = "corporation";
    public const S_CORPORATION = "s_corporation";
    public const NONPROFIT = "nonprofit";
    public const GOVERNMENT = "government";
    public const TRUST = "trust";
}
