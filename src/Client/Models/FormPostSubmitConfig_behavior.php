<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class FormPostSubmitConfig_behavior extends Enum {
    public const SHOW_MESSAGE = "show_message";
    public const AUTO_LOGIN = "auto_login";
    public const REDIRECT = "redirect";
    public const MANUAL_FOLLOWUP = "manual_followup";
}
