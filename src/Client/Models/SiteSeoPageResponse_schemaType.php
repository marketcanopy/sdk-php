<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class SiteSeoPageResponse_schemaType extends Enum {
    public const WEB_PAGE = "WebPage";
    public const ABOUT_PAGE = "AboutPage";
    public const CONTACT_PAGE = "ContactPage";
    public const F_A_Q_PAGE = "FAQPage";
    public const SERVICE = "Service";
    public const PRODUCT = "Product";
    public const COLLECTION_PAGE = "CollectionPage";
}
