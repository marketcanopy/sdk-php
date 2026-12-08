<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class WorkflowResponse_status extends Enum {
    public const DRAFT = "draft";
    public const PUBLISHED = "published";
    public const PAUSED = "paused";
    public const ARCHIVED = "archived";
}
