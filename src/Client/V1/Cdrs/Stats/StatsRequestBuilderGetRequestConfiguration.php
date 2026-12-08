<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs\Stats;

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
     * @param GetDirectionQueryParameterType|null $direction 
     * @param string|null $endDate Inclusive end (ISO date)
     * @param GetGroupByQueryParameterType|null $groupBy 
     * @param GetSessionTypeQueryParameterType|null $sessionType 
     * @param string|null $startDate Inclusive start (ISO date)
     * @param string|null $timezone IANA timezone for date/hour bucketing (e.g. America/New_York). Defaults to UTC.
     * @param string|null $userId Filter by user/agent id
     * @return StatsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetDirectionQueryParameterType $direction = null, ?string $endDate = null, ?GetGroupByQueryParameterType $groupBy = null, ?GetSessionTypeQueryParameterType $sessionType = null, ?string $startDate = null, ?string $timezone = null, ?string $userId = null): StatsRequestBuilderGetQueryParameters {
        return new StatsRequestBuilderGetQueryParameters($direction, $endDate, $groupBy, $sessionType, $startDate, $timezone, $userId);
    }

}
