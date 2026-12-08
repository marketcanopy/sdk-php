<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class AutomationCollectInfoAction_contactRequirement extends Enum {
    public const EMAIL = "email";
    public const PHONE = "phone";
    public const EMAIL_AND_PHONE = "email_and_phone";
    public const EMAIL_OR_PHONE = "email_or_phone";
}
