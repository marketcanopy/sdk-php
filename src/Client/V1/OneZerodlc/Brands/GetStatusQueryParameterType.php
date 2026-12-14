<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Brands;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const DRAFT = "draft";
    public const PENDING = "pending";
    public const REGISTRY = "registry";
    public const CHANGES = "changes";
    public const FAILED = "failed";
    public const REGISTERED = "registered";
    public const SUSPENDED = "suspended";
}
