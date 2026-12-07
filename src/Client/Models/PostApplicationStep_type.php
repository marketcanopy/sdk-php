<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PostApplicationStep_type extends Enum {
    public const QUOTES = "quotes";
    public const PAYMENT = "payment";
    public const BIND = "bind";
    public const CONFIRMATION = "confirmation";
}
