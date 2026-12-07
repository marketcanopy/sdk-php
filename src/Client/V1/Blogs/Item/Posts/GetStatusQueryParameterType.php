<?php

namespace MarketCanopy\Sdk\Client\V1\Blogs\Item\Posts;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const DRAFT = "draft";
    public const SCHEDULED = "scheduled";
    public const PUBLISHED = "published";
    public const ARCHIVED = "archived";
}
