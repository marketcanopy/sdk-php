<?php

namespace MarketCanopy\Sdk\Client\V1\KnowledgeDocuments;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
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
