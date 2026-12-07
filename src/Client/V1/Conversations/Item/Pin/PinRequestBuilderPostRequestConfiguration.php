<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Pin;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PinRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PinRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?PinRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PinRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PinRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PinRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PinRequestBuilderPostQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return PinRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): PinRequestBuilderPostQueryParameters {
        return new PinRequestBuilderPostQueryParameters($populateCustomerOrganization);
    }

}
