<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Unblock;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class UnblockRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var UnblockRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?UnblockRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new UnblockRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param UnblockRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?UnblockRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new UnblockRequestBuilderPostQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return UnblockRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): UnblockRequestBuilderPostQueryParameters {
        return new UnblockRequestBuilderPostQueryParameters($populateCustomerOrganization);
    }

}
