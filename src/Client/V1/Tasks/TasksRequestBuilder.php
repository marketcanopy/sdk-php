<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\CreateTaskDto;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\TaskGetResponse;
use MarketCanopy\Sdk\Client\Models\TasksListResponse;
use MarketCanopy\Sdk\Client\V1\Tasks\BoardCounts\BoardCountsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Tasks\Bulk\BulkRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Tasks\Entity\EntityRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Tasks\Item\TasksItemRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Tasks\My\MyRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/tasks
*/
class TasksRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The boardCounts property
    */
    public function boardCounts(): BoardCountsRequestBuilder {
        return new BoardCountsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The bulk property
    */
    public function bulk(): BulkRequestBuilder {
        return new BulkRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The entity property
    */
    public function entity(): EntityRequestBuilder {
        return new EntityRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The my property
    */
    public function my(): MyRequestBuilder {
        return new MyRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.tasks.item collection
     * @param string $id Task ID
     * @return TasksItemRequestBuilder
    */
    public function byId(string $id): TasksItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new TasksItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new TasksRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/tasks{?activityTypeId*,assignedTo*,completedAfter*,dateFrom*,dateTo*,delegateId*,dueAfter*,dueBefore*,kind*,limit*,needsInput*,overdue*,page*,parentId*,priority*,projectId*,ready*,refId*,refType*,runState*,runThreadId*,search*,sortBy*,sortOrder*,stageId*,visibility*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists tasks across the organization with filters for assignee, board column, priority, visibility, linked record and due date. Where a task stands is its column (ADR 0316). For the calling user's own dashboard figures, use the my-counts and my-upcoming routes.Requires the API key permission `tasks.get`.
     * @param TasksRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<TasksListResponse|null>
     * @throws Exception
    */
    public function get(?TasksRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [TasksListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Creates a task, optionally linked to a referenced entity such as a lead or application.Requires the API key permission `tasks.create`.
     * @param CreateTaskDto $body The request body
     * @param TasksRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<TaskGetResponse|null>
     * @throws Exception
    */
    public function post(CreateTaskDto $body, ?TasksRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [TaskGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists tasks across the organization with filters for assignee, board column, priority, visibility, linked record and due date. Where a task stands is its column (ADR 0316). For the calling user's own dashboard figures, use the my-counts and my-upcoming routes.Requires the API key permission `tasks.get`.
     * @param TasksRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?TasksRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Creates a task, optionally linked to a referenced entity such as a lead or application.Requires the API key permission `tasks.create`.
     * @param CreateTaskDto $body The request body
     * @param TasksRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CreateTaskDto $body, ?TasksRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return TasksRequestBuilder
    */
    public function withUrl(string $rawUrl): TasksRequestBuilder {
        return new TasksRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
