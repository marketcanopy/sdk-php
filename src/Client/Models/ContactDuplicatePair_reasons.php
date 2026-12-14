<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactDuplicatePair_reasons extends Enum {
    public const EMAIL = "email";
    public const PHONE = "phone";
    public const NAME_COMPANY = "name_company";
    public const NAME_EMAIL_DOMAIN = "name_email_domain";
}
