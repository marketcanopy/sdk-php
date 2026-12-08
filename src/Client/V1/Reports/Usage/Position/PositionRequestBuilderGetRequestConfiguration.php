<?php

namespace MarketCanopy\Sdk\Client\V1\Reports\Usage\Position;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PositionRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PositionRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PositionRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PositionRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PositionRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PositionRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PositionRequestBuilderGetQueryParameters.
     * @param string|null $periodId Period to report on. Defaults to the newest period.
     * @return PositionRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $periodId = null): PositionRequestBuilderGetQueryParameters {
        return new PositionRequestBuilderGetQueryParameters($periodId);
    }

}
