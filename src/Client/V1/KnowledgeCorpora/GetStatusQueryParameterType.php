<?php

namespace MarketCanopy\Sdk\Client\V1\KnowledgeCorpora;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const ACTIVE = "active";
    public const ARCHIVED = "archived";
}
