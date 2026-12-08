<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Brands;

/**
 * Create a brand and submit it for review (charges the registration fee to `payment`), or save a draft
*/
class BrandsRequestBuilderPostQueryParameters 
{
    /**
     * @var bool|null $draft Save as a draft without submitting (no fee, no completeness check)
    */
    public ?bool $draft = null;
    
    /**
     * Instantiates a new BrandsRequestBuilderPostQueryParameters and sets the default values.
     * @param bool|null $draft Save as a draft without submitting (no fee, no completeness check)
    */
    public function __construct(?bool $draft = null) {
        $this->draft = $draft;
    }

}
