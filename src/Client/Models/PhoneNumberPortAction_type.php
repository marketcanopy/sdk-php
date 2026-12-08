<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PhoneNumberPortAction_type extends Enum {
    public const CANCEL = "cancel";
    public const REQUEST_CANCEL = "request_cancel";
    public const APPROVE = "approve";
    public const REJECT = "reject";
    public const REQUEST_CHANGES = "request_changes";
    public const REQUEST_INFO = "request_info";
    public const SET_PRICING = "set_pricing";
    public const MARK_SUBMITTED = "mark_submitted";
    public const UPDATE_NUMBERS = "update_numbers";
    public const CHANGE_STATUS = "change_status";
}
