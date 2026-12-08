<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports;

/**
 * Create a port and submit it, charging its total to `payment` (omitted only when the total is zero), or save a draft with `?draft=true`
*/
class PortsRequestBuilderPostQueryParameters 
{
    /**
     * @var bool|null $draft Save as a draft without submitting (no charge, no completeness check)
    */
    public ?bool $draft = null;
    
    /**
     * Instantiates a new PortsRequestBuilderPostQueryParameters and sets the default values.
     * @param bool|null $draft Save as a draft without submitting (no charge, no completeness check)
    */
    public function __construct(?bool $draft = null) {
        $this->draft = $draft;
    }

}
