<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Close;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CloseRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CloseRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?CloseRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CloseRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CloseRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CloseRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CloseRequestBuilderPostQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return CloseRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): CloseRequestBuilderPostQueryParameters {
        return new CloseRequestBuilderPostQueryParameters($populateCustomerOrganization);
    }

}
