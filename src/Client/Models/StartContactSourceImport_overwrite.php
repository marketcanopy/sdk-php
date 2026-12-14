<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class StartContactSourceImport_overwrite extends Enum {
    public const FIRST_NAME = "firstName";
    public const MIDDLE_NAME = "middleName";
    public const LAST_NAME = "lastName";
    public const DISPLAY_NAME = "displayName";
    public const COMPANY_NAME = "companyName";
    public const EMAIL = "email";
    public const PHONE = "phone";
    public const FAX = "fax";
    public const ADDRESS = "address";
    public const CUSTOM = "custom";
}
