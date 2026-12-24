<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class LeadScoreReasonKind extends Enum {
    public const ASKED_FOR_CONTACT = "asked_for_contact";
    public const PAYMENT_UNFINISHED = "payment_unfinished";
    public const FORM_SUBMITTED = "form_submitted";
    public const QUOTE_ENGAGED = "quote_engaged";
    public const FORM_UNFINISHED = "form_unfinished";
    public const REPLIED = "replied";
    public const KEY_PAGE_RETURNED = "key_page_returned";
    public const EMAIL_CLICKED = "email_clicked";
    public const KEY_PAGE_VIEWED = "key_page_viewed";
    public const SERVED_STATE = "served_state";
    public const OPEN_REQUEST = "open_request";
    public const REACHABLE = "reachable";
    public const COMPANY = "company";
}
