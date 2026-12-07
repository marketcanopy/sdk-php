<?php

namespace MarketCanopy\Sdk\Client\V1\Pipelines;

use Microsoft\Kiota\Abstractions\Enum;

class GetEntityTypeQueryParameterType extends Enum {
    public const LEADS = "leads";
    public const APPLICATIONS = "applications";
    public const TASKS = "tasks";
}
