<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TenDlcAction_type extends Enum {
    public const APPROVE = "approve";
    public const REJECT = "reject";
    public const REQUEST_CHANGES = "request_changes";
    public const CHANGE_STATUS = "change_status";
    public const RESUBMIT = "resubmit";
    public const ORDER_VETTING = "order_vetting";
    public const SET_IDENTITY_STATUS = "set_identity_status";
    public const MARK_ACTIVE = "mark_active";
    public const ASSIGN_NUMBERS = "assign_numbers";
    public const UNASSIGN_NUMBER = "unassign_number";
}
