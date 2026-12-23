<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Enum;

class FormPayment_kind extends Enum {
    public const PRICE = "price";
    public const ITEMS = "items";
    public const PRODUCTS = "products";
    public const AMOUNT = "amount";
}
