<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class PipelineResponseDto_entityType extends Enum {
    public const LEADS = "leads";
    public const APPLICATIONS = "applications";
    public const TASKS = "tasks";
}
