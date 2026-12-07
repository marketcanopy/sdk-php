<?php

namespace MarketCanopy\Sdk\Client\V1\Leads\Item;

use MarketCanopy\Sdk\Client\Models\LeadGetPopulateParam;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class LeadsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var LeadsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?LeadsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new LeadsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param LeadsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?LeadsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new LeadsItemRequestBuilderGetQueryParameters.
     * @param array<LeadGetPopulateParam>|null $populate Repeatable relations to populate. Supported: siteId. Example: ?populate=siteId
     * @return LeadsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $populate = null): LeadsItemRequestBuilderGetQueryParameters {
        return new LeadsItemRequestBuilderGetQueryParameters($populate);
    }

}
