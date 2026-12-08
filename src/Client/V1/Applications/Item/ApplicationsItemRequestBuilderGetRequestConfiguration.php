<?php

namespace MarketCanopy\Sdk\Client\V1\Applications\Item;

use MarketCanopy\Sdk\Client\Models\ApplicationGetPopulateParam;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ApplicationsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ApplicationsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ApplicationsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ApplicationsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ApplicationsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ApplicationsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ApplicationsItemRequestBuilderGetQueryParameters.
     * @param array<ApplicationGetPopulateParam>|null $populate Repeatable relations to populate. Supported: productId, siteId. Example: ?populate=siteId
     * @return ApplicationsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $populate = null): ApplicationsItemRequestBuilderGetQueryParameters {
        return new ApplicationsItemRequestBuilderGetQueryParameters($populate);
    }

}
