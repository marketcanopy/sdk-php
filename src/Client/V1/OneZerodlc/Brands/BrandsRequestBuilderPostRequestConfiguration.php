<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Brands;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class BrandsRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var BrandsRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?BrandsRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new BrandsRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param BrandsRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?BrandsRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new BrandsRequestBuilderPostQueryParameters.
     * @param bool|null $draft Save as a draft without submitting (no fee, no completeness check)
     * @return BrandsRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?bool $draft = null): BrandsRequestBuilderPostQueryParameters {
        return new BrandsRequestBuilderPostQueryParameters($draft);
    }

}
