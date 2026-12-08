<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class Submission_submissionMethod extends Enum {
    public const API = "api";
    public const EMAIL = "email";
    public const LINK = "link";
    public const MANUAL = "manual";
    public const BROWSER = "browser";
}
