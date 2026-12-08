<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class VoipFaxResponse_status extends Enum {
    public const QUEUED = "queued";
    public const RENDERING = "rendering";
    public const SENDING = "sending";
    public const SENT = "sent";
    public const RECEIVING = "receiving";
    public const RECEIVED = "received";
    public const FAILED = "failed";
}
