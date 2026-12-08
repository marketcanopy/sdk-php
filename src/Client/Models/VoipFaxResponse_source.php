<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class VoipFaxResponse_source extends Enum {
    public const WEB = "web";
    public const MOBILE = "mobile";
    public const DESKTOP = "desktop";
    public const API = "api";
    public const EMAIL = "email";
}
