<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Pin;

/**
 * Pins the thread to the top of the inbox for the whole organization. Pinning is org-wide, unlike read state which is per-user.Requires the API key permission `conversations.patch`.
*/
class PinRequestBuilderPostQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new PinRequestBuilderPostQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
