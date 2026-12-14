<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactSourceField_suggestedTarget extends Enum {
    public const EXTERNAL_ID = "externalId";
    public const FIRST_NAME = "firstName";
    public const MIDDLE_NAME = "middleName";
    public const LAST_NAME = "lastName";
    public const DISPLAY_NAME = "displayName";
    public const COMPANY_NAME = "companyName";
    public const JOB_TITLE = "jobTitle";
    public const EMAIL = "email";
    public const PHONE = "phone";
    public const ADDRESS = "address";
    public const SUBSCRIPTION_STATUS = "subscriptionStatus";
    public const TAGS = "tags";
}
