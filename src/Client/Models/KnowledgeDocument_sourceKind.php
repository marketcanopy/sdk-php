<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class KnowledgeDocument_sourceKind extends Enum {
    public const UPLOAD = "upload";
    public const URL = "url";
    public const INLINE = "inline";
    public const LINKED = "linked";
}
