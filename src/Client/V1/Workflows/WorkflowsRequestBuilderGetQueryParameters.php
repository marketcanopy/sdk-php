<?php

namespace MarketCanopy\Sdk\Client\V1\Workflows;

use MarketCanopy\Sdk\Client\Models\WorkflowStatus;

/**
 * Requires the API key permission `workflows.get`.
*/
class WorkflowsRequestBuilderGetQueryParameters 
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
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $search Optional search across workflow name (case-insensitive)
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
     * @var array<WorkflowStatus> $status Filter by workflow status (repeatable or comma-separated). Example: ?status=draft&status=published
    */
    public array $status;
    
    /**
     * Instantiates a new WorkflowsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Optional search across workflow name (case-insensitive)
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param array<WorkflowStatus>|null $status Filter by workflow status (repeatable or comma-separated). Example: ?status=draft&status=published
    */
    public function __construct(?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?array $status = null) {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status?? [];
    }

}
