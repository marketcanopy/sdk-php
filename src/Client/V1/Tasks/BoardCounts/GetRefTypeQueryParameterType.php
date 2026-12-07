<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\BoardCounts;

use Microsoft\Kiota\Abstractions\Enum;

class GetRefTypeQueryParameterType extends Enum {
    public const LEAD = "lead";
    public const APPLICATION = "application";
    public const CONTACT = "contact";
    public const POLICY = "policy";
    public const QUOTE = "quote";
    public const CDR = "cdr";
    public const WORKFLOW_RUN = "workflow_run";
    public const ORGANIZATION = "organization";
    public const ROOM_MEETING = "room_meeting";
    public const CHAT_ROOM = "chat_room";
    public const OTHER = "other";
}
