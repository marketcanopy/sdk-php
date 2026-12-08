<?php

namespace MarketCanopy\Sdk\Client\V1\FieldSets;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Requires the API key permission `field_sets.get`.
*/
class FieldSetsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var GetEntityTypeQueryParameterType|null $entityType Filter by entity type (includes generic fieldsets with no entityType). Used by filter metadata optionsRef.
    */
    public ?GetEntityTypeQueryParameterType $entityType = null;
    
    /**
     * @QueryParameter("include")
     * @var string|null $escapedInclude Comma-separated includes. Supported: fields (populates items.fieldId and groups.items.fieldId), stage (populates stage via stageId)
    */
    public ?string $escapedInclude = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var GetModuleQueryParameterType|null $module Optional module filter. If provided, returns field sets scoped to this module or to none. If omitted, returns every field set the organization owns and the platform templates of the product lines its plan holds.
    */
    public ?GetModuleQueryParameterType $module = null;
    
    /**
     * @var string|null $organizationId Admin-only: filter by owner organizationId
    */
    public ?string $organizationId = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $search Search query
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sortBy Sort field
    */
    public ?string $sortBy = null;
    
    /**
     * @var GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public ?GetSortOrderQueryParameterType $sortOrder = null;
    
    /**
     * @var string|null $stageId Filter by stageId (Stage.id)
    */
    public ?string $stageId = null;
    
    /**
     * @var GetStatusQueryParameterType|null $status 
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * Instantiates a new FieldSetsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $dateFrom = null, ?string $dateTo = null, ?GetEntityTypeQueryParameterType $entityType = null, ?string $escapedInclude = null, ?float $limit = null, ?GetModuleQueryParameterType $module = null, ?string $organizationId = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $stageId = null, ?GetStatusQueryParameterType $status = null) {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->entityType = $entityType;
        $this->escapedInclude = $escapedInclude;
        $this->limit = $limit;
        $this->module = $module;
        $this->organizationId = $organizationId;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->stageId = $stageId;
        $this->status = $status;
    }

}
