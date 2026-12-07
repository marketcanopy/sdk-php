<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Unread;

/**
 * Marks the thread unread for the calling user only, the inverse of mark-read. Read state is per-user.Requires the API key permission `conversations.patch`.
*/
class UnreadRequestBuilderPatchQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new UnreadRequestBuilderPatchQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
