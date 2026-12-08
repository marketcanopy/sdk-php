<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class FieldSetItemOverrides_computeWhen extends Enum {
    public const ON_CREATE = "onCreate";
    public const ON_SOURCE_CHANGE = "onSourceChange";
    public const ALWAYS = "always";
}
