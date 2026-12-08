<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class KnowledgeArticleRevisionResponse_action extends Enum {
    public const CREATE = "create";
    public const UPDATE = "update";
    public const PUBLISH = "publish";
    public const UNPUBLISH = "unpublish";
    public const ARCHIVE = "archive";
    public const APPLY = "apply";
}
