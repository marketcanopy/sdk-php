<?php

namespace MarketCanopy\Sdk\Client\V1\Reports\Calls;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CallsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CallsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CallsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CallsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CallsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CallsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CallsRequestBuilderGetQueryParameters.
     * @param string|null $from Inclusive lower bound. An ISO instant, or `YYYY-MM-DD` read as a local date in the report timezone.
     * @param GetGranularityQueryParameterType|null $granularity 
     * @param string|null $timezone IANA timezone. Defaults to the organization's configured timezone.
     * @param string|null $to EXCLUSIVE upper bound, same forms as `from`.
     * @return CallsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $from = null, ?GetGranularityQueryParameterType $granularity = null, ?string $timezone = null, ?string $to = null): CallsRequestBuilderGetQueryParameters {
        return new CallsRequestBuilderGetQueryParameters($from, $granularity, $timezone, $to);
    }

}
