<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class VoipFaxResponse_failureCode extends Enum {
    public const NOT_IN_SERVICE = "not_in_service";
    public const INVALID_NUMBER = "invalid_number";
    public const NOT_A_FAX = "not_a_fax";
    public const BUSY = "busy";
    public const NO_ANSWER = "no_answer";
    public const REJECTED = "rejected";
}
