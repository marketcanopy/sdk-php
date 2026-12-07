<?php

namespace MarketCanopy\Sdk\Client\V1\Stages;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class StagesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var StagesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?StagesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new StagesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param StagesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?StagesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new StagesRequestBuilderGetQueryParameters.
     * @param GetCategoryQueryParameterType|null $category Optional category filter
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param GetEntityTypeQueryParameterType|null $entityType Optional entity filter. Omit to return all entity types.
     * @param float|null $limit Items per page
     * @param GetModuleQueryParameterType|null $module Optional module filter. If provided, returns global stages plus stages scoped to the given module. If omitted, returns stages across all modules.
     * @param float|null $page Page number (1-indexed)
     * @param string|null $pipelineId Optional pipeline filter. Omit to return the stages of every pipeline this organization can see — correct for an admin list, and wrong for a funnel, which must name one pipeline (ADR 0243 decision 9).
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status Filter by status (default: active)
     * @return StagesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetCategoryQueryParameterType $category = null, ?string $dateFrom = null, ?string $dateTo = null, ?GetEntityTypeQueryParameterType $entityType = null, ?float $limit = null, ?GetModuleQueryParameterType $module = null, ?float $page = null, ?string $pipelineId = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null): StagesRequestBuilderGetQueryParameters {
        return new StagesRequestBuilderGetQueryParameters($category, $dateFrom, $dateTo, $entityType, $limit, $module, $page, $pipelineId, $search, $sortBy, $sortOrder, $status);
    }

}
