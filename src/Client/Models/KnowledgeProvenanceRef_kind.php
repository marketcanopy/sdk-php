<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class KnowledgeProvenanceRef_kind extends Enum {
    public const GITHUB_PULL_REQUEST = "github_pull_request";
    public const GITHUB_FILE = "github_file";
    public const WEB_PAGE = "web_page";
    public const PORTAL_PROCEDURE = "portal_procedure";
    public const SCREENSHOT = "screenshot";
    public const SUPPORT_SIGNAL = "support_signal";
}
