<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Numbers\Regions;

/**
 * Requires the API key permission `phone_numbers.get`.
*/
class RegionsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $country 
    */
    public ?string $country = null;
    
    /**
     * Instantiates a new RegionsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $country 
    */
    public function __construct(?string $country = null) {
        $this->country = $country;
    }

}
