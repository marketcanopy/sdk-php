<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Reopen;

/**
 * Reopens a closed thread, clearing its closed markers. The inverse of close.Requires the API key permission `conversations.patch`.
*/
class ReopenRequestBuilderPostQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new ReopenRequestBuilderPostQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
