<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Campaigns;

use Microsoft\Kiota\Abstractions\Enum;

class GetSortByQueryParameterType extends Enum {
    public const NAME = "name";
    public const BRAND_NAME = "brandName";
    public const ORGANIZATION_NAME = "organizationName";
    public const STATUS = "status";
    public const USE_CASE = "useCase";
    public const SUBMITTED_AT = "submittedAt";
    public const CREATED_AT = "createdAt";
    public const UPDATED_AT = "updatedAt";
}
