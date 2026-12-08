<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class KnowledgeDocument_status extends Enum {
    public const PENDING = "pending";
    public const EXTRACTING = "extracting";
    public const EXTRACTED = "extracted";
    public const CHUNKING = "chunking";
    public const EMBEDDING = "embedding";
    public const INDEXED = "indexed";
    public const FAILED = "failed";
    public const DISABLED = "disabled";
    public const SUPERSEDED = "superseded";
}
