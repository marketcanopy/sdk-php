<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\BoardCounts;

use Microsoft\Kiota\Abstractions\Enum;

class GetGroupByQueryParameterType extends Enum {
    public const ASSIGNED_TO = "assignedTo";
    public const DELEGATE_ID = "delegateId";
    public const PRIORITY = "priority";
    public const RUN_STATE = "runState";
}
