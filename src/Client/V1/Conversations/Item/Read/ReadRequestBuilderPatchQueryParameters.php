<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Read;

/**
 * Marks the thread read for the calling user only. Read state is per-user and does not affect what other members of the organization see.Requires the API key permission `conversations.patch`.
*/
class ReadRequestBuilderPatchQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new ReadRequestBuilderPatchQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
