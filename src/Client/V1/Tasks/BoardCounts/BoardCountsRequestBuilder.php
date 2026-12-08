<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\BoardCounts;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\TaskBoardCountsResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/tasks/board-counts
*/
class BoardCountsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new BoardCountsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/tasks/board-counts{?activityTypeId*,assignedTo*,completedAfter*,dateFrom*,dateTo*,delegateId*,dueAfter*,dueBefore*,groupBy*,kind*,limit*,needsInput*,overdue*,page*,parentId*,priority*,projectId*,ready*,refId*,refType*,runState*,runThreadId*,search*,sortBy*,sortOrder*,stageId*,visibility*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns task totals keyed by stageId for the Kanban board column headers. Accepts the same filters as the list route so the counts describe the same set of tasks the board is showing. A `stageId` filter is ignored here — the rollup always spans every column. With `groupBy` it also returns the same counts once per owner, agent, priority or run state, each with its label.Requires the API key permission `tasks.get`.
     * @param BoardCountsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<TaskBoardCountsResponse|null>
     * @throws Exception
    */
    public function get(?BoardCountsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [TaskBoardCountsResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns task totals keyed by stageId for the Kanban board column headers. Accepts the same filters as the list route so the counts describe the same set of tasks the board is showing. A `stageId` filter is ignored here — the rollup always spans every column. With `groupBy` it also returns the same counts once per owner, agent, priority or run state, each with its label.Requires the API key permission `tasks.get`.
     * @param BoardCountsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?BoardCountsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return BoardCountsRequestBuilder
    */
    public function withUrl(string $rawUrl): BoardCountsRequestBuilder {
        return new BoardCountsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
