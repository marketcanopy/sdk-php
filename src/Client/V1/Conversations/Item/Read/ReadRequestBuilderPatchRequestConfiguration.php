<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Read;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ReadRequestBuilderPatchRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ReadRequestBuilderPatchQueryParameters|null $queryParameters Request query parameters
    */
    public ?ReadRequestBuilderPatchQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ReadRequestBuilderPatchRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ReadRequestBuilderPatchQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ReadRequestBuilderPatchQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ReadRequestBuilderPatchQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return ReadRequestBuilderPatchQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): ReadRequestBuilderPatchQueryParameters {
        return new ReadRequestBuilderPatchQueryParameters($populateCustomerOrganization);
    }

}
