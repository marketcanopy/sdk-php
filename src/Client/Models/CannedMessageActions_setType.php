<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CannedMessageActions_setType extends Enum {
    public const QUESTION = "question";
    public const INCIDENT = "incident";
    public const PROBLEM = "problem";
    public const TASK = "task";
}
