<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class AdminAuditEvent_credentialKind extends Enum {
    public const USER_SESSION = "user_session";
    public const API_KEY = "api_key";
    public const MCP_TOKEN = "mcp_token";
    public const SYSTEM = "system";
}
