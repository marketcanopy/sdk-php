<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\HandBackToAgent;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class HandBackToAgentRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var HandBackToAgentRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?HandBackToAgentRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new HandBackToAgentRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param HandBackToAgentRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?HandBackToAgentRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new HandBackToAgentRequestBuilderPostQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return HandBackToAgentRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): HandBackToAgentRequestBuilderPostQueryParameters {
        return new HandBackToAgentRequestBuilderPostQueryParameters($populateCustomerOrganization);
    }

}
