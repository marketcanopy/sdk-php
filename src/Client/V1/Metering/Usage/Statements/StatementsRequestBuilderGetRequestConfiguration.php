<?php

namespace MarketCanopy\Sdk\Client\V1\Metering\Usage\Statements;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class StatementsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var StatementsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?StatementsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new StatementsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param StatementsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?StatementsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new StatementsRequestBuilderGetQueryParameters.
     * @param string|null $limit 
     * @return StatementsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $limit = null): StatementsRequestBuilderGetQueryParameters {
        return new StatementsRequestBuilderGetQueryParameters($limit);
    }

}
