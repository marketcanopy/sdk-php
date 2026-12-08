<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChannelMessageTurnSummary_reason extends Enum {
    public const FUNDING = "funding";
    public const ENTITLEMENT = "entitlement";
    public const PROFILE_INACTIVE = "profile_inactive";
    public const EMPTY_CONTEXT = "empty_context";
    public const SESSION_UNRESOLVED = "session_unresolved";
    public const APPROVAL_REQUIRED = "approval_required";
    public const APPROVAL_LIMIT = "approval_limit";
    public const POLICY_DENY = "policy_deny";
    public const EMPTY_REPLY = "empty_reply";
    public const ERROR = "error";
    public const CHANNEL_MISSING = "channel_missing";
    public const CONFERENCE_INACTIVE = "conference_inactive";
    public const CONFERENCE_CLOSED = "conference_closed";
    public const PROFILE_NOT_EXTERNAL = "profile_not_external";
    public const STOPPED = "stopped";
    public const OWNER_MISSING = "owner_missing";
    public const OWNER_LEFT = "owner_left";
    public const DAILY_LIMIT = "daily_limit";
    public const AGENT_REMOVED = "agent_removed";
}
