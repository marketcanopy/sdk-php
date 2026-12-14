<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactImportOptions_matchOn extends Enum {
    public const EXTERNAL_ID = "externalId";
    public const EMAIL = "email";
    public const PHONE = "phone";
}
