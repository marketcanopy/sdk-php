<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactTimelineItem_kind extends Enum {
    public const ACTIVITY = "activity";
    public const NOTE = "note";
    public const CALL = "call";
    public const MEETING = "meeting";
    public const MESSAGE = "message";
    public const EMAIL = "email";
    public const TASK = "task";
}
