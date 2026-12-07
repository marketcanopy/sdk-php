<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item;

/**
 * Returns a single conversation thread with its metadata. Messages within the thread are retrieved through the messages routes.Requires the API key permission `conversations.get`.
*/
class ConversationItemRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new ConversationItemRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
