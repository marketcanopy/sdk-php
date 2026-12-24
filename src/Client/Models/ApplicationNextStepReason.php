<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ApplicationNextStepReason extends Enum {
    public const PAYMENT_UNFINISHED = "payment_unfinished";
    public const ASKED_FOR_CONTACT = "asked_for_contact";
    public const REPLIED = "replied";
    public const QUOTE_ENGAGED = "quote_engaged";
    public const QUOTED = "quoted";
    public const QUOTE_EXPIRED = "quote_expired";
    public const FORM_UNFINISHED = "form_unfinished";
    public const NOT_QUOTED = "not_quoted";
}
