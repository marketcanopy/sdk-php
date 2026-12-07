<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\BoardCounts;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class BoardCountsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var BoardCountsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?BoardCountsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new BoardCountsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param BoardCountsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?BoardCountsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new BoardCountsRequestBuilderGetQueryParameters.
     * @param array<string>|null $activityTypeId One activity type or several
     * @param array<string>|null $assignedTo One owner or several
     * @param string|null $completedAfter The done window of a board: a task in a closed column (done, canceled) counts only when it was closed on or after this instant. Tasks in open and started columns are not affected.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param array<string>|null $delegateId One delegated agent or several
     * @param string|null $dueAfter Due on or after this date
     * @param string|null $dueBefore Due on or before this date
     * @param GetGroupByQueryParameterType|null $groupBy Split the counts into one group per owner, agent, priority or run state. Each group carries its label and its own counts per stage.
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
     * @return BoardCountsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $activityTypeId = null, ?array $assignedTo = null, ?string $completedAfter = null, ?string $dateFrom = null, ?string $dateTo = null, ?array $delegateId = null, ?string $dueAfter = null, ?string $dueBefore = null, ?GetGroupByQueryParameterType $groupBy = null, ?GetKindQueryParameterType $kind = null, ?float $limit = null, ?bool $needsInput = null, ?bool $overdue = null, ?float $page = null, ?string $parentId = null, ?array $priority = null, ?array $projectId = null, ?bool $ready = null, ?string $refId = null, ?GetRefTypeQueryParameterType $refType = null, ?array $runState = null, ?string $runThreadId = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?array $stageId = null, ?GetVisibilityQueryParameterType $visibility = null): BoardCountsRequestBuilderGetQueryParameters {
        return new BoardCountsRequestBuilderGetQueryParameters($activityTypeId, $assignedTo, $completedAfter, $dateFrom, $dateTo, $delegateId, $dueAfter, $dueBefore, $groupBy, $kind, $limit, $needsInput, $overdue, $page, $parentId, $priority, $projectId, $ready, $refId, $refType, $runState, $runThreadId, $search, $sortBy, $sortOrder, $stageId, $visibility);
    }

}
