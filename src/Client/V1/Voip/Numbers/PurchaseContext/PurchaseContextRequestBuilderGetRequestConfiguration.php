<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Numbers\PurchaseContext;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PurchaseContextRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PurchaseContextRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PurchaseContextRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PurchaseContextRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PurchaseContextRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PurchaseContextRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PurchaseContextRequestBuilderGetQueryParameters.
     * @param string|null $country ISO 3166-1 alpha-2 country whose number classes `offerings` describes; defaults to the organization country
     * @return PurchaseContextRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $country = null): PurchaseContextRequestBuilderGetQueryParameters {
        return new PurchaseContextRequestBuilderGetQueryParameters($country);
    }

}
