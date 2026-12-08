<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ProductCategory_lineOfBusiness extends Enum {
    public const SURETY = "surety";
    public const PROPERTY = "property";
    public const CASUALTY = "casualty";
    public const LIFE = "life";
    public const HEALTH = "health";
    public const PERSONAL_AUTO = "personal_auto";
    public const PERSONAL_PROPERTY = "personal_property";
    public const PERSONAL_LIABILITY = "personal_liability";
    public const PERSONAL_SPECIALTY = "personal_specialty";
    public const AVIATION = "aviation";
}
