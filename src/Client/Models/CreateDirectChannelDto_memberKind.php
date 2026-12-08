<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CreateDirectChannelDto_memberKind extends Enum {
    public const USER = "User";
    public const ASSISTANT_PROFILE = "AssistantProfile";
    public const CONFERENCE_GUEST = "ConferenceGuest";
}
