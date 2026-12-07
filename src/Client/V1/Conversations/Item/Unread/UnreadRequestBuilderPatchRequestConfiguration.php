<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Unread;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class UnreadRequestBuilderPatchRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var UnreadRequestBuilderPatchQueryParameters|null $queryParameters Request query parameters
    */
    public ?UnreadRequestBuilderPatchQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new UnreadRequestBuilderPatchRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param UnreadRequestBuilderPatchQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?UnreadRequestBuilderPatchQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new UnreadRequestBuilderPatchQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return UnreadRequestBuilderPatchQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): UnreadRequestBuilderPatchQueryParameters {
        return new UnreadRequestBuilderPatchQueryParameters($populateCustomerOrganization);
    }

}
