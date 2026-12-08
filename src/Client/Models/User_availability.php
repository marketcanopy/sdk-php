<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class User_availability extends Enum {
    public const ONLINE = "online";
    public const BUSY = "busy";
    public const AWAY = "away";
    public const OFFLINE = "offline";
}
