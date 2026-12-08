<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class FirewallChannel extends Enum {
    public const ALL = "all";
    public const VOICE = "voice";
    public const SMS = "sms";
    public const EMAIL = "email";
    public const CHAT = "chat";
    public const API = "api";
}
