<?php

namespace MarketCanopy\Sdk\Client\V1\FieldSets;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class FieldSetsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var FieldSetsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?FieldSetsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new FieldSetsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param FieldSetsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?FieldSetsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new FieldSetsRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param GetEntityTypeQueryParameterType|null $entityType Filter by entity type (includes generic fieldsets with no entityType). Used by filter metadata optionsRef.
     * @param string|null $escapedInclude Comma-separated includes. Supported: fields (populates items.fieldId and groups.items.fieldId), stage (populates stage via stageId)
     * @param float|null $limit Items per page
     * @param GetModuleQueryParameterType|null $module Optional module filter. If provided, returns field sets scoped to this module or to none. If omitted, returns every field set the organization owns and the platform templates of the product lines its plan holds.
     * @param string|null $organizationId Admin-only: filter by owner organizationId
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param string|null $stageId Filter by stageId (Stage.id)
     * @param GetStatusQueryParameterType|null $status 
     * @return FieldSetsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?GetEntityTypeQueryParameterType $entityType = null, ?string $escapedInclude = null, ?float $limit = null, ?GetModuleQueryParameterType $module = null, ?string $organizationId = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $stageId = null, ?GetStatusQueryParameterType $status = null): FieldSetsRequestBuilderGetQueryParameters {
        return new FieldSetsRequestBuilderGetQueryParameters($dateFrom, $dateTo, $entityType, $escapedInclude, $limit, $module, $organizationId, $page, $search, $sortBy, $sortOrder, $stageId, $status);
    }

}
