<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class EntityTagResponseDto_entityType extends Enum {
    public const LEADS = "leads";
    public const APPLICATIONS = "applications";
    public const QUOTES = "quotes";
    public const POLICIES = "policies";
    public const PRODUCT_TEMPLATES = "product-templates";
    public const CONTACTS = "contacts";
    public const TASKS = "tasks";
    public const USERS = "users";
}
