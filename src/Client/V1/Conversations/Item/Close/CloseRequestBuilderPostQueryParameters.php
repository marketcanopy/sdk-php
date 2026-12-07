<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Close;

/**
 * Closes the thread, stamping closedAt and closedByUserId. By default this RESOLVES the thread (ticketStatus "solved"), which an inbound customer reply reopens by itself. Pass `terminal: true` to close it permanently (ticketStatus "closed") so no customer message can revive it — only an agent, via reopen. Neither deletes the thread.Requires the API key permission `conversations.patch`.
*/
class CloseRequestBuilderPostQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new CloseRequestBuilderPostQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
