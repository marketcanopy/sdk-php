<?php

namespace MarketCanopy\Sdk\Client\V1\WorkflowRuns\Item;

/**
 * Requires the API key permission `workflows.get`.
*/
class WorkflowRunsItemRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $includePayloads Include step payloads (inputData, resolvedConfig, outputData) and the full trigger event snapshot. Omitted by default to keep responses small; the run inspector fetches payloads lazily.
    */
    public ?bool $includePayloads = null;
    
    /**
     * Instantiates a new WorkflowRunsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $includePayloads Include step payloads (inputData, resolvedConfig, outputData) and the full trigger event snapshot. Omitted by default to keep responses small; the run inspector fetches payloads lazily.
    */
    public function __construct(?bool $includePayloads = null) {
        $this->includePayloads = $includePayloads;
    }

}
