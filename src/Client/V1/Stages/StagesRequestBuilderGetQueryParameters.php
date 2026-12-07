<?php

namespace MarketCanopy\Sdk\Client\V1\Stages;

/**
 * Requires the API key permission `stages.get`.
*/
class StagesRequestBuilderGetQueryParameters 
{
    /**
     * @var GetCategoryQueryParameterType|null $category Optional category filter
    */
    public ?GetCategoryQueryParameterType $category = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var GetEntityTypeQueryParameterType|null $entityType Optional entity filter. Omit to return all entity types.
    */
    public ?GetEntityTypeQueryParameterType $entityType = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var GetModuleQueryParameterType|null $module Optional module filter. If provided, returns global stages plus stages scoped to the given module. If omitted, returns stages across all modules.
    */
    public ?GetModuleQueryParameterType $module = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $pipelineId Optional pipeline filter. Omit to return the stages of every pipeline this organization can see — correct for an admin list, and wrong for a funnel, which must name one pipeline (ADR 0243 decision 9).
    */
    public ?string $pipelineId = null;
    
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
     * @var GetStatusQueryParameterType|null $status Filter by status (default: active)
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * Instantiates a new StagesRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?GetCategoryQueryParameterType $category = null, ?string $dateFrom = null, ?string $dateTo = null, ?GetEntityTypeQueryParameterType $entityType = null, ?float $limit = null, ?GetModuleQueryParameterType $module = null, ?float $page = null, ?string $pipelineId = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null) {
        $this->category = $category;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->entityType = $entityType;
        $this->limit = $limit;
        $this->module = $module;
        $this->page = $page;
        $this->pipelineId = $pipelineId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
    }

}
