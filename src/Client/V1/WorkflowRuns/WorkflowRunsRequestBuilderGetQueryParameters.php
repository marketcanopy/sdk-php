<?php

namespace MarketCanopy\Sdk\Client\V1\WorkflowRuns;

use MarketCanopy\Sdk\Client\Models\NexusServices;
use MarketCanopy\Sdk\Client\Models\TriggerType;
use MarketCanopy\Sdk\Client\Models\WorkflowRunStatus;

/**
 * Requires the API key permission `workflows.get`.
*/
class WorkflowRunsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $contextEntityId Filter by context entity id
    */
    public ?string $contextEntityId = null;
    
    /**
     * @var NexusServices|null $contextEntityType Filter by context entity type
    */
    public ?NexusServices $contextEntityType = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var bool|null $isTestRun Filter by test runs (based on triggerData.isTestRun)
    */
    public ?bool $isTestRun = null;
    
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
     * @var GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public ?GetSortOrderQueryParameterType $sortOrder = null;
    
    /**
     * @var array<WorkflowRunStatus> $status Filter by run status (repeatable or comma-separated). Example: ?status=completed&status=failed
    */
    public array $status;
    
    /**
     * @var TriggerType|null $triggerType Filter by trigger type
    */
    public ?TriggerType $triggerType = null;
    
    /**
     * @var string|null $workflowId Filter by workflow id
    */
    public ?string $workflowId = null;
    
    /**
     * Instantiates a new WorkflowRunsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $contextEntityId Filter by context entity id
     * @param NexusServices|null $contextEntityType Filter by context entity type
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param bool|null $isTestRun Filter by test runs (based on triggerData.isTestRun)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param array<WorkflowRunStatus>|null $status Filter by run status (repeatable or comma-separated). Example: ?status=completed&status=failed
     * @param TriggerType|null $triggerType Filter by trigger type
     * @param string|null $workflowId Filter by workflow id
    */
    public function __construct(?string $contextEntityId = null, ?NexusServices $contextEntityType = null, ?string $dateFrom = null, ?string $dateTo = null, ?bool $isTestRun = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?array $status = null, ?TriggerType $triggerType = null, ?string $workflowId = null) {
        $this->contextEntityId = $contextEntityId;
        $this->contextEntityType = $contextEntityType;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->isTestRun = $isTestRun;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status?? [];
        $this->triggerType = $triggerType;
        $this->workflowId = $workflowId;
    }

}
