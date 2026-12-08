<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChannelMessageMentionRef_kind extends Enum {
    public const USER = "User";
    public const ASSISTANT_PROFILE = "AssistantProfile";
    public const CONFERENCE_GUEST = "ConferenceGuest";
}
