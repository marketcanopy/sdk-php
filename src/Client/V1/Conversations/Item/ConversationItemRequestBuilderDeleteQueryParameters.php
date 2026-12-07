<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item;

/**
 * Soft-deletes the thread by stamping deletedAt. The record is retained and excluded from listings rather than erased.Requires the API key permission `conversations.delete`.
*/
class ConversationItemRequestBuilderDeleteQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new ConversationItemRequestBuilderDeleteQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
