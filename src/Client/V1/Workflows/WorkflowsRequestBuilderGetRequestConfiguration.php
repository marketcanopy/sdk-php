<?php

namespace MarketCanopy\Sdk\Client\V1\Workflows;

use MarketCanopy\Sdk\Client\Models\WorkflowStatus;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WorkflowsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WorkflowsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WorkflowsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WorkflowsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WorkflowsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WorkflowsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WorkflowsRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Optional search across workflow name (case-insensitive)
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param array<WorkflowStatus>|null $status Filter by workflow status (repeatable or comma-separated). Example: ?status=draft&status=published
     * @return WorkflowsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?array $status = null): WorkflowsRequestBuilderGetQueryParameters {
        return new WorkflowsRequestBuilderGetQueryParameters($dateFrom, $dateTo, $limit, $page, $search, $sortBy, $sortOrder, $status);
    }

}
