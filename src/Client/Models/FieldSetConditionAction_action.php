<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class FieldSetConditionAction_action extends Enum {
    public const SHOW = "show";
    public const HIDE = "hide";
    public const REQUIRE = "require";
    public const UNREQUIRE = "unrequire";
    public const SET_VALUE = "setValue";
    public const SET_OPTIONS = "setOptions";
}
