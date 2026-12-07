<?php

namespace MarketCanopy\Sdk\Client\V1\Pipelines\Reorder;

use Microsoft\Kiota\Abstractions\Enum;

class PatchEntityTypeQueryParameterType extends Enum {
    public const LEADS = "leads";
    public const APPLICATIONS = "applications";
    public const TASKS = "tasks";
}
