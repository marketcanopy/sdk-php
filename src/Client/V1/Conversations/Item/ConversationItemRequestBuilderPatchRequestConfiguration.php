<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ConversationItemRequestBuilderPatchRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ConversationItemRequestBuilderPatchQueryParameters|null $queryParameters Request query parameters
    */
    public ?ConversationItemRequestBuilderPatchQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ConversationItemRequestBuilderPatchRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ConversationItemRequestBuilderPatchQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ConversationItemRequestBuilderPatchQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ConversationItemRequestBuilderPatchQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return ConversationItemRequestBuilderPatchQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): ConversationItemRequestBuilderPatchQueryParameters {
        return new ConversationItemRequestBuilderPatchQueryParameters($populateCustomerOrganization);
    }

}
