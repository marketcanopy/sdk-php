<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Calls;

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
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param GetDirectionQueryParameterType|null $direction 
     * @param string|null $from Filter by caller number (E.164 substring).
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param string|null $startedAfter Call window start (ISO date). Matches startedAt >= value.
     * @param string|null $startedBefore Call window end (ISO date). Matches startedAt <= value.
     * @param array<GetStatusQueryParameterType>|null $status Filter by status (repeatable or comma-separated).
     * @param string|null $to Filter by destination number (E.164 substring).
     * @return CallsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?GetDirectionQueryParameterType $direction = null, ?string $from = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $startedAfter = null, ?string $startedBefore = null, ?array $status = null, ?string $to = null): CallsRequestBuilderGetQueryParameters {
        return new CallsRequestBuilderGetQueryParameters($dateFrom, $dateTo, $direction, $from, $limit, $page, $search, $sortBy, $sortOrder, $startedAfter, $startedBefore, $status, $to);
    }

}
