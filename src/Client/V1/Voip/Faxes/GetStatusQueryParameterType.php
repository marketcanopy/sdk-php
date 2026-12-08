<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Faxes;

use Microsoft\Kiota\Abstractions\Enum;

class GetStatusQueryParameterType extends Enum {
    public const QUEUED = "queued";
    public const RENDERING = "rendering";
    public const SENDING = "sending";
    public const SENT = "sent";
    public const RECEIVING = "receiving";
    public const RECEIVED = "received";
    public const FAILED = "failed";
}
