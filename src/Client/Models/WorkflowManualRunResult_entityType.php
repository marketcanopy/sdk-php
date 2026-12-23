<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class WorkflowManualRunResult_entityType extends Enum {
    public const LEADS = "leads";
    public const APPLICATIONS = "applications";
    public const QUOTES = "quotes";
    public const POLICIES = "policies";
    public const ACTIVITIES = "activities";
    public const USERS = "users";
    public const CONTACTS = "contacts";
    public const CONVERSATIONS = "conversations";
}
