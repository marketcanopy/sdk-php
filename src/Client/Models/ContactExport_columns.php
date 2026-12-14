<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactExport_columns extends Enum {
    public const ID = "id";
    public const FIRST_NAME = "firstName";
    public const MIDDLE_NAME = "middleName";
    public const LAST_NAME = "lastName";
    public const DISPLAY_NAME = "displayName";
    public const COMPANY_NAME = "companyName";
    public const PRIMARY_EMAIL = "primaryEmail";
    public const PRIMARY_PHONE_E164 = "primaryPhoneE164";
    public const FAX_PHONE_E164 = "faxPhoneE164";
    public const EXTERNAL_ID = "externalId";
    public const OWNER = "owner";
    public const TAGS = "tags";
    public const ADDRESS = "address";
    public const SOURCE_CHANNEL = "sourceChannel";
    public const FIRST_SEEN_AT = "firstSeenAt";
    public const LAST_SEEN_AT = "lastSeenAt";
    public const CREATED_AT = "createdAt";
}
