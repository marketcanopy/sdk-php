<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Unpin;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class UnpinRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var UnpinRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?UnpinRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new UnpinRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param UnpinRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?UnpinRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new UnpinRequestBuilderPostQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return UnpinRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): UnpinRequestBuilderPostQueryParameters {
        return new UnpinRequestBuilderPostQueryParameters($populateCustomerOrganization);
    }

}
