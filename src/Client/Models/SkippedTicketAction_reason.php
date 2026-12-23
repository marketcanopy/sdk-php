<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SkippedTicketAction_reason extends Enum {
    public const NOT_A_TICKET = "not_a_ticket";
    public const ASSIGNEE_NOT_ACTIVE = "assignee_not_active";
    public const ANOTHER_OPEN_CONVERSATION = "another_open_conversation";
    public const TICKET_MERGED = "ticket_merged";
}
