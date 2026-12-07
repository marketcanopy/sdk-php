<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks;

/**
 * Lists tasks across the organization with filters for assignee, board column, priority, visibility, linked record and due date. Where a task stands is its column (ADR 0316). For the calling user's own dashboard figures, use the my-counts and my-upcoming routes.Requires the API key permission `tasks.get`.
*/
class TasksRequestBuilderGetQueryParameters 
{
    /**
     * @var array<string>|null $activityTypeId One activity type or several
    */
    public ?array $activityTypeId = null;
    
    /**
     * @var array<string>|null $assignedTo One owner or several
    */
    public ?array $assignedTo = null;
    
    /**
     * @var string|null $completedAfter The done window of a board: a task in a closed column (done, canceled) counts only when it was closed on or after this instant. Tasks in open and started columns are not affected.
    */
    public ?string $completedAfter = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var array<string>|null $delegateId One delegated agent or several
    */
    public ?array $delegateId = null;
    
    /**
     * @var string|null $dueAfter Due on or after this date
    */
    public ?string $dueAfter = null;
    
    /**
     * @var string|null $dueBefore Due on or before this date
    */
    public ?string $dueBefore = null;
    
    /**
     * @var GetKindQueryParameterType|null $kind Tasks or epics
    */
    public ?GetKindQueryParameterType $kind = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var bool|null $needsInput Only tasks whose agent waits on a person (true) or not
    */
    public ?bool $needsInput = null;
    
    /**
     * @var bool|null $overdue Include overdue tasks (due before now, not completed)
    */
    public ?bool $overdue = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $parentId Children of this epic or parent task
    */
    public ?string $parentId = null;
    
    /**
     * @var array<string>|null $priority One priority or several
    */
    public ?array $priority = null;
    
    /**
     * @var array<string>|null $projectId One Canopy project or several: tasks that name the project, and tasks that name none under an epic that does (the project an agent would work them in, ADR 0648).
    */
    public ?array $projectId = null;
    
    /**
     * @var bool|null $ready Only tasks an agent may claim now (true) or may not (false)
    */
    public ?bool $ready = null;
    
    /**
     * @var string|null $refId 
    */
    public ?string $refId = null;
    
    /**
     * @var GetRefTypeQueryParameterType|null $refType 
    */
    public ?GetRefTypeQueryParameterType $refType = null;
    
    /**
     * @var array<string>|null $runState One run state or several
    */
    public ?array $runState = null;
    
    /**
     * @var string|null $runThreadId Tasks whose current agent run works in this project thread (its session id)
    */
    public ?string $runThreadId = null;
    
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
     * @var array<string>|null $stageId One board stage or several. One backs a paged read per board column; several back the list and timeline stage filters.
    */
    public ?array $stageId = null;
    
    /**
     * @var GetVisibilityQueryParameterType|null $visibility Filter by visibility (ADR-0306 §10).
    */
    public ?GetVisibilityQueryParameterType $visibility = null;
    
    /**
     * Instantiates a new TasksRequestBuilderGetQueryParameters and sets the default values.
     * @param array<string>|null $activityTypeId One activity type or several
     * @param array<string>|null $assignedTo One owner or several
     * @param string|null $completedAfter The done window of a board: a task in a closed column (done, canceled) counts only when it was closed on or after this instant. Tasks in open and started columns are not affected.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param array<string>|null $delegateId One delegated agent or several
     * @param string|null $dueAfter Due on or after this date
     * @param string|null $dueBefore Due on or before this date
     * @param GetKindQueryParameterType|null $kind Tasks or epics
     * @param float|null $limit Items per page
     * @param bool|null $needsInput Only tasks whose agent waits on a person (true) or not
     * @param bool|null $overdue Include overdue tasks (due before now, not completed)
     * @param float|null $page Page number (1-indexed)
     * @param string|null $parentId Children of this epic or parent task
     * @param array<string>|null $priority One priority or several
     * @param array<string>|null $projectId One Canopy project or several: tasks that name the project, and tasks that name none under an epic that does (the project an agent would work them in, ADR 0648).
     * @param bool|null $ready Only tasks an agent may claim now (true) or may not (false)
     * @param string|null $refId 
     * @param GetRefTypeQueryParameterType|null $refType 
     * @param array<string>|null $runState One run state or several
     * @param string|null $runThreadId Tasks whose current agent run works in this project thread (its session id)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param array<string>|null $stageId One board stage or several. One backs a paged read per board column; several back the list and timeline stage filters.
     * @param GetVisibilityQueryParameterType|null $visibility Filter by visibility (ADR-0306 §10).
    */
    public function __construct(?array $activityTypeId = null, ?array $assignedTo = null, ?string $completedAfter = null, ?string $dateFrom = null, ?string $dateTo = null, ?array $delegateId = null, ?string $dueAfter = null, ?string $dueBefore = null, ?GetKindQueryParameterType $kind = null, ?float $limit = null, ?bool $needsInput = null, ?bool $overdue = null, ?float $page = null, ?string $parentId = null, ?array $priority = null, ?array $projectId = null, ?bool $ready = null, ?string $refId = null, ?GetRefTypeQueryParameterType $refType = null, ?array $runState = null, ?string $runThreadId = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?array $stageId = null, ?GetVisibilityQueryParameterType $visibility = null) {
        $this->activityTypeId = $activityTypeId;
        $this->assignedTo = $assignedTo;
        $this->completedAfter = $completedAfter;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->delegateId = $delegateId;
        $this->dueAfter = $dueAfter;
        $this->dueBefore = $dueBefore;
        $this->kind = $kind;
        $this->limit = $limit;
        $this->needsInput = $needsInput;
        $this->overdue = $overdue;
        $this->page = $page;
        $this->parentId = $parentId;
        $this->priority = $priority;
        $this->projectId = $projectId;
        $this->ready = $ready;
        $this->refId = $refId;
        $this->refType = $refType;
        $this->runState = $runState;
        $this->runThreadId = $runThreadId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->stageId = $stageId;
        $this->visibility = $visibility;
    }

}
