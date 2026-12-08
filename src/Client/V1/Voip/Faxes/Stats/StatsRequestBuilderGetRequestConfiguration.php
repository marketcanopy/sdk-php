<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Faxes\Stats;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class StatsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var StatsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?StatsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new StatsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param StatsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?StatsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new StatsRequestBuilderGetQueryParameters.
     * @param string|null $faxAccountRef Only count faxes on this box
     * @return StatsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $faxAccountRef = null): StatsRequestBuilderGetQueryParameters {
        return new StatsRequestBuilderGetQueryParameters($faxAccountRef);
    }

}
