<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Block;

/**
 * Blocks the contact behind this conversation org-wide, so further inbound messages from them are rejected.Requires the API key permission `conversations.patch`.
*/
class BlockRequestBuilderPostQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new BlockRequestBuilderPostQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
