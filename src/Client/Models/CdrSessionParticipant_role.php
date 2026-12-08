<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CdrSessionParticipant_role extends Enum {
    public const INITIATOR = "initiator";
    public const RECIPIENT = "recipient";
    public const PARTICIPANT = "participant";
    public const HOST = "host";
    public const VIEWER = "viewer";
}
