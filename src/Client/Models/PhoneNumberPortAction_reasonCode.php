<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PhoneNumberPortAction_reasonCode extends Enum {
    public const ACCOUNT_NUMBER_MISMATCH = "account_number_mismatch";
    public const PIN_INVALID = "pin_invalid";
    public const NAME_MISMATCH = "name_mismatch";
    public const ADDRESS_MISMATCH = "address_mismatch";
    public const BTN_MISMATCH = "btn_mismatch";
    public const FOC_REJECTED = "foc_rejected";
    public const NOT_PORTABLE = "not_portable";
    public const CARRIER_RESTRICTION = "carrier_restriction";
    public const NUMBER_INACTIVE = "number_inactive";
    public const MISSING_INFORMATION = "missing_information";
    public const DOCUMENT_REJECTED = "document_rejected";
    public const LOSING_CARRIER_UNRESPONSIVE = "losing_carrier_unresponsive";
    public const SPLIT_REQUIRED = "split_required";
    public const OTHER = "other";
}
