<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class FieldInputConfigDto_type extends Enum {
    public const TEXT = "text";
    public const TEXTAREA = "textarea";
    public const NUMBER = "number";
    public const CURRENCY = "currency";
    public const PERCENTAGE = "percentage";
    public const DATE = "date";
    public const DATE_RANGE = "date-range";
    public const SELECT = "select";
    public const MULTI_SELECT = "multi-select";
    public const RADIO = "radio";
    public const CHECKBOX = "checkbox";
    public const BOOLEAN = "boolean";
    public const SEARCH = "search";
    public const ADDRESS = "address";
    public const PHONE = "phone";
    public const EIN = "ein";
    public const SSN = "ssn";
    public const FILE = "file";
    public const SIGNATURE = "signature";
    public const HIDDEN = "hidden";
}
