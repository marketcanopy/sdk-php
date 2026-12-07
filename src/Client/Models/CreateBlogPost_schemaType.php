<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CreateBlogPost_schemaType extends Enum {
    public const BLOG_POSTING = "BlogPosting";
    public const HOW_TO = "HowTo";
    public const F_A_Q_PAGE = "FAQPage";
}
