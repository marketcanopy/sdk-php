<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ConversationItemRequestBuilderDeleteRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ConversationItemRequestBuilderDeleteQueryParameters|null $queryParameters Request query parameters
    */
    public ?ConversationItemRequestBuilderDeleteQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ConversationItemRequestBuilderDeleteRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ConversationItemRequestBuilderDeleteQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ConversationItemRequestBuilderDeleteQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ConversationItemRequestBuilderDeleteQueryParameters.
     * @param bool|null $populateCustomerOrganization 
     * @return ConversationItemRequestBuilderDeleteQueryParameters
    */
    public static function createQueryParameters(?bool $populateCustomerOrganization = null): ConversationItemRequestBuilderDeleteQueryParameters {
        return new ConversationItemRequestBuilderDeleteQueryParameters($populateCustomerOrganization);
    }

}
