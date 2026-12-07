<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class DomainVerificationRecordDto_recordType extends Enum {
    public const T_X_T = "TXT";
    public const C_N_A_M_E = "CNAME";
    public const M_X = "MX";
    public const A = "A";
}
