<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TicketLinkResponse_kind extends Enum {
    public const MERGED_INTO = "merged_into";
    public const MERGED_FROM = "merged_from";
    public const SPLIT_INTO = "split_into";
    public const SPLIT_FROM = "split_from";
}
