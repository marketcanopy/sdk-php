<?php

namespace MarketCanopy\Sdk\Client\V1\TeamChat\Channels;

use Microsoft\Kiota\Abstractions\Enum;

class GetTabQueryParameterType extends Enum {
    public const ALL = "all";
    public const UNREAD = "unread";
    public const MUTED = "muted";
}
