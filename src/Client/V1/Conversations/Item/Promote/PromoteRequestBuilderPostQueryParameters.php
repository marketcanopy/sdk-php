<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Promote;

/**
 * Promotes the conversation into a lead, creating the lead and linking it back to this thread.Requires the API key permission `conversations.patch`.
*/
class PromoteRequestBuilderPostQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new PromoteRequestBuilderPostQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
