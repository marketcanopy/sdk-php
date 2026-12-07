<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\HandBackToAgent;

/**
 * Clears `agentHandoff`, so the agent its texting number or inbound address names answers the next customer message (ADR 0423 decision 4). Refused for a live chat and for a thread no agent answers.Requires the API key permission `conversations.patch`.
*/
class HandBackToAgentRequestBuilderPostQueryParameters 
{
    /**
     * @var bool|null $populateCustomerOrganization 
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * Instantiates a new HandBackToAgentRequestBuilderPostQueryParameters and sets the default values.
     * @param bool|null $populateCustomerOrganization 
    */
    public function __construct(?bool $populateCustomerOrganization = null) {
        $this->populateCustomerOrganization = $populateCustomerOrganization;
    }

}
