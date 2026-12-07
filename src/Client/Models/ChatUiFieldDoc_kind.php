<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChatUiFieldDoc_kind extends Enum {
    public const TEXT = "text";
    public const TEXTAREA = "textarea";
    public const SELECT = "select";
    public const MULTISELECT = "multiselect";
}
