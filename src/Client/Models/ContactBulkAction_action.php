<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactBulkAction_action extends Enum {
    public const ADD_TAGS = "add_tags";
    public const REMOVE_TAGS = "remove_tags";
    public const ASSIGN_OWNER = "assign_owner";
    public const DELETE = "delete";
    public const SET_EMAIL_SUBSCRIPTION = "set_email_subscription";
    public const ENROLL_WORKFLOW = "enroll_workflow";
}
