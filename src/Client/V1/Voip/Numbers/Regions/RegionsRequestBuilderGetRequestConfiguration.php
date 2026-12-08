<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Numbers\Regions;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class RegionsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var RegionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?RegionsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new RegionsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param RegionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?RegionsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new RegionsRequestBuilderGetQueryParameters.
     * @param string|null $country 
     * @return RegionsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $country = null): RegionsRequestBuilderGetQueryParameters {
        return new RegionsRequestBuilderGetQueryParameters($country);
    }

}
