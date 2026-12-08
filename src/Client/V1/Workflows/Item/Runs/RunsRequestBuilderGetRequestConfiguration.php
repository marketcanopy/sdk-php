<?php

namespace MarketCanopy\Sdk\Client\V1\Workflows\Item\Runs;

use MarketCanopy\Sdk\Client\Models\TriggerType;
use MarketCanopy\Sdk\Client\Models\WorkflowRunStatus;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class RunsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var RunsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?RunsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new RunsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param RunsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?RunsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new RunsRequestBuilderGetQueryParameters.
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
     * @return RunsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?bool $isTestRun = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?array $status = null, ?TriggerType $triggerType = null): RunsRequestBuilderGetQueryParameters {
        return new RunsRequestBuilderGetQueryParameters($dateFrom, $dateTo, $isTestRun, $limit, $page, $search, $sortBy, $sortOrder, $status, $triggerType);
    }

}
