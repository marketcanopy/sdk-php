<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TaskBoardCountsDto_groupBy extends Enum {
    public const ASSIGNED_TO = "assignedTo";
    public const DELEGATE_ID = "delegateId";
    public const PRIORITY = "priority";
    public const RUN_STATE = "runState";
}
