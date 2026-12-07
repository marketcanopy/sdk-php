<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class DomainVerificationDto_purpose extends Enum {
    public const SITE_ROUTING = "site_routing";
    public const EMAIL_SENDING = "email_sending";
    public const HELPDESK_PORTAL = "helpdesk_portal";
    public const PLUGIN_PUBLISHER = "plugin_publisher";
    public const BLOG_HOSTING = "blog_hosting";
}
