<?php

namespace MarketCanopy\Sdk\Client\V1\Pipelines;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PipelinesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PipelinesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PipelinesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PipelinesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PipelinesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PipelinesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PipelinesRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param GetEntityTypeQueryParameterType|null $entityType 
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @return PipelinesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?GetEntityTypeQueryParameterType $entityType = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null): PipelinesRequestBuilderGetQueryParameters {
        return new PipelinesRequestBuilderGetQueryParameters($dateFrom, $dateTo, $entityType, $limit, $page, $search, $sortBy, $sortOrder);
    }

}
