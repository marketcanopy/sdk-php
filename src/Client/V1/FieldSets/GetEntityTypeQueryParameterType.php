<?php

namespace MarketCanopy\Sdk\Client\V1\FieldSets;

use Microsoft\Kiota\Abstractions\Enum;

class GetEntityTypeQueryParameterType extends Enum {
    public const LEADS = "leads";
    public const APPLICATIONS = "applications";
    public const TASKS = "tasks";
}
