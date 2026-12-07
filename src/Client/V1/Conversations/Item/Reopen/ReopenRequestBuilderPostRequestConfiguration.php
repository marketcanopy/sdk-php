<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Reopen;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ReopenRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ReopenRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?ReopenRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ReopenRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ReopenRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ReopenRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ReopenRequestBuilderPostQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return ReopenRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): ReopenRequestBuilderPostQueryParameters {
        return new ReopenRequestBuilderPostQueryParameters($populateCustomerOrganization);
    }

}
