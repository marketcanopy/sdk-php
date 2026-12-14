<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class MergeContactDuplicate_keepFromMergee extends Enum {
    public const COMPANY_NAME = "companyName";
    public const DISPLAY_NAME = "displayName";
    public const FIRST_NAME = "firstName";
    public const MIDDLE_NAME = "middleName";
    public const LAST_NAME = "lastName";
    public const AVATAR_FILE_ID = "avatarFileId";
    public const PRIMARY_EMAIL = "primaryEmail";
    public const PRIMARY_PHONE_E164 = "primaryPhoneE164";
    public const FAX_PHONE_E164 = "faxPhoneE164";
    public const EXTERNAL_ID = "externalId";
    public const ADDRESS = "address";
    public const OWNER_USER_ID = "ownerUserId";
}
