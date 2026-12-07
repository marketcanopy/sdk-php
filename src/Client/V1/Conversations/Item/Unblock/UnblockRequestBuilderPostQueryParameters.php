<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Unblock;

/**
 * Unblocks the conversation's contact org-wide, the inverse of block.Requires the API key permission `conversations.patch`.
*/
class UnblockRequestBuilderPostQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new UnblockRequestBuilderPostQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
