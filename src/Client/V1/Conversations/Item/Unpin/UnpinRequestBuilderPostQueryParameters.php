<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Unpin;

/**
 * Removes an org-wide pin from the thread, the inverse of pin.Requires the API key permission `conversations.patch`.
*/
class UnpinRequestBuilderPostQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new UnpinRequestBuilderPostQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
