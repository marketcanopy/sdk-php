<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Numbers\PurchaseContext;

/**
 * Requires the API key permission `phone_numbers.get`.
*/
class PurchaseContextRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $country ISO 3166-1 alpha-2 country whose number classes `offerings` describes; defaults to the organization country
    */
    public ?string $country = null;
    
    /**
     * Instantiates a new PurchaseContextRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $country ISO 3166-1 alpha-2 country whose number classes `offerings` describes; defaults to the organization country
    */
    public function __construct(?string $country = null) {
        $this->country = $country;
    }

}
