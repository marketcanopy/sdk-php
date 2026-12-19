<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TaskSourceInfo_type extends Enum {
    public const MANUAL = "manual";
    public const WORKFLOW = "workflow";
    public const SYSTEM = "system";
    public const RECURRING = "recurring";
    public const API = "api";
    public const ASSISTANT = "assistant";
    public const SUGGESTION = "suggestion";
}
