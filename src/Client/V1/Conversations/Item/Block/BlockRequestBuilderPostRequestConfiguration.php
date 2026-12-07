<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Block;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class BlockRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var BlockRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?BlockRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new BlockRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param BlockRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?BlockRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new BlockRequestBuilderPostQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return BlockRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): BlockRequestBuilderPostQueryParameters {
        return new BlockRequestBuilderPostQueryParameters($populateCustomerOrganization);
    }

}
