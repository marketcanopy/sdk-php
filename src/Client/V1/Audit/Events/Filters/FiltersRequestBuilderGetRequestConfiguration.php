<?php

namespace MarketCanopy\Sdk\Client\V1\Audit\Events\Filters;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class FiltersRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var FiltersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?FiltersRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new FiltersRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param FiltersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?FiltersRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new FiltersRequestBuilderGetQueryParameters.
     * @param string|null $organizationId Organization whose events to read. Platform super admins only; every other caller reads their own active organization.
     * @return FiltersRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $organizationId = null): FiltersRequestBuilderGetQueryParameters {
        return new FiltersRequestBuilderGetQueryParameters($organizationId);
    }

}
