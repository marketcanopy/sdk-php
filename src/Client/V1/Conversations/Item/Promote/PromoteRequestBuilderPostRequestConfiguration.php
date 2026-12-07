<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Promote;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PromoteRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PromoteRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?PromoteRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PromoteRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PromoteRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PromoteRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PromoteRequestBuilderPostQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return PromoteRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): PromoteRequestBuilderPostQueryParameters {
        return new PromoteRequestBuilderPostQueryParameters($populateCustomerOrganization);
    }

}
