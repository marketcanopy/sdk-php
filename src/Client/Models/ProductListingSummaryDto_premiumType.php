<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ProductListingSummaryDto_premiumType extends Enum {
    public const FIXED = "fixed";
    public const FORMULA = "formula";
    public const SUBJECT_TO_UNDERWRITING = "subject_to_underwriting";
}
