<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Numbers\Search;

use Microsoft\Kiota\Abstractions\Enum;

class GetMatchModeQueryParameterType extends Enum {
    public const START = "start";
    public const ANYWHERE = "anywhere";
    public const END = "end";
}
