<?php

namespace MarketCanopy\Sdk\Client\V1\Pipelines\Reorder;

/**
 * Requires the API key permission `stages.patch`.
*/
class ReorderRequestBuilderPatchQueryParameters 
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
     * @var PatchEntityTypeQueryParameterType|null $entityType 
    */
    public ?PatchEntityTypeQueryParameterType $entityType = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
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
     * @var PatchSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public ?PatchSortOrderQueryParameterType $sortOrder = null;
    
    /**
     * Instantiates a new ReorderRequestBuilderPatchQueryParameters and sets the default values.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param PatchEntityTypeQueryParameterType|null $entityType 
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param PatchSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public function __construct(?string $dateFrom = null, ?string $dateTo = null, ?PatchEntityTypeQueryParameterType $entityType = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?PatchSortOrderQueryParameterType $sortOrder = null) {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->entityType = $entityType;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
    }

}
