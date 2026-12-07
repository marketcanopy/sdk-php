<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Counts;

use Microsoft\Kiota\Abstractions\Enum;

class GetTypeQueryParameterType extends Enum {
    public const QUESTION = "question";
    public const INCIDENT = "incident";
    public const PROBLEM = "problem";
    public const TASK = "task";
}
