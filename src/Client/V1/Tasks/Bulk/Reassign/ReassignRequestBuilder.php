<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\Bulk\Reassign;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\BulkReassignResponse;
use MarketCanopy\Sdk\Client\Models\BulkReassignTasksDto;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/tasks/bulk/reassign
*/
class ReassignRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new ReassignRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/tasks/bulk/reassign');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Reassigns every open task from one user to another in a single operation, typically used when a user leaves. Completed tasks keep their original assignee.Requires the API key permission `tasks.patch`.
     * @param BulkReassignTasksDto $body The request body
     * @param ReassignRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<BulkReassignResponse|null>
     * @throws Exception
    */
    public function post(BulkReassignTasksDto $body, ?ReassignRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [BulkReassignResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Reassigns every open task from one user to another in a single operation, typically used when a user leaves. Completed tasks keep their original assignee.Requires the API key permission `tasks.patch`.
     * @param BulkReassignTasksDto $body The request body
     * @param ReassignRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(BulkReassignTasksDto $body, ?ReassignRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ReassignRequestBuilder
    */
    public function withUrl(string $rawUrl): ReassignRequestBuilder {
        return new ReassignRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
