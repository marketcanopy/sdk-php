<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item;

/**
 * Updates thread-level metadata such as subject, assignee or tags. Does not change read, pinned or closed state, which have dedicated routes.Requires the API key permission `conversations.patch`.
*/
class ConversationItemRequestBuilderPatchQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new ConversationItemRequestBuilderPatchQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
