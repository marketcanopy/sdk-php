<?php

namespace MarketCanopy\Sdk\Client\V1\Pipelines\Reorder;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ReorderRequestBuilderPatchRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ReorderRequestBuilderPatchQueryParameters|null $queryParameters Request query parameters
    */
    public ?ReorderRequestBuilderPatchQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ReorderRequestBuilderPatchRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ReorderRequestBuilderPatchQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ReorderRequestBuilderPatchQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ReorderRequestBuilderPatchQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param PatchEntityTypeQueryParameterType|null $entityType 
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param PatchSortOrderQueryParameterType|null $sortOrder Sort order
     * @return ReorderRequestBuilderPatchQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?PatchEntityTypeQueryParameterType $entityType = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?PatchSortOrderQueryParameterType $sortOrder = null): ReorderRequestBuilderPatchQueryParameters {
        return new ReorderRequestBuilderPatchQueryParameters($dateFrom, $dateTo, $entityType, $limit, $page, $search, $sortBy, $sortOrder);
    }

}
