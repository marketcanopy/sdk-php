<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SiteIndexNowRunResponse_status extends Enum {
    public const RUNNING = "running";
    public const SUCCESS = "success";
    public const ERROR = "error";
}
