<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ContactSource_connection extends Enum {
    public const PERSON = "person";
    public const ORGANIZATION = "organization";
    public const NONE = "none";
}
