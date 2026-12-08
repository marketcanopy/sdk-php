<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Brands;

use Microsoft\Kiota\Abstractions\Enum;

class GetSortByQueryParameterType extends Enum {
    public const DISPLAY_NAME = "displayName";
    public const ORGANIZATION_NAME = "organizationName";
    public const STATUS = "status";
    public const SUBMITTED_AT = "submittedAt";
    public const CREATED_AT = "createdAt";
    public const UPDATED_AT = "updatedAt";
}
