<?php

namespace MarketCanopy\Sdk\Client\V1\WorkflowRuns\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WorkflowRunsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WorkflowRunsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WorkflowRunsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WorkflowRunsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WorkflowRunsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WorkflowRunsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WorkflowRunsItemRequestBuilderGetQueryParameters.
     * @param bool|null $includePayloads Include step payloads (inputData, resolvedConfig, outputData) and the full trigger event snapshot. Omitted by default to keep responses small; the run inspector fetches payloads lazily.
     * @return WorkflowRunsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?bool $includePayloads = null): WorkflowRunsItemRequestBuilderGetQueryParameters {
        return new WorkflowRunsItemRequestBuilderGetQueryParameters($includePayloads);
    }

}
