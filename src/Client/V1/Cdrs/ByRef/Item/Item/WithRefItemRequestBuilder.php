<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs\ByRef\Item\Item;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\CdrsListResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/cdrs/by-ref/{refType}/{refId}
*/
class WithRefItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new WithRefItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/cdrs/by-ref/{refType}/{refId}{?agentOutcome*,agentRef*,createdAfter*,createdBefore*,dateFrom*,dateTo*,direction*,evaluation*,evaluatorKey*,evaluatorOutcome*,executionMode*,filterId*,fromNumber*,hasRecording*,hasVoicemail*,includeQueueCalls*,includeTestCalls*,leg*,limit*,maxDuration*,minDuration*,needsFollowUp*,page*,profileId*,provider*,queueAgentUserRef*,queueRef*,refId*,refType*,rootCdrId*,search*,sessionType*,sortBy*,sortOrder*,startedAfter*,startedBefore*,status*,toNumber*,userId*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Requires the API key permission `cdrs.get`.
     * @param WithRefItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CdrsListResponse|null>
     * @throws Exception
    */
    public function get(?WithRefItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CdrsListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Requires the API key permission `cdrs.get`.
     * @param WithRefItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?WithRefItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return WithRefItemRequestBuilder
    */
    public function withUrl(string $rawUrl): WithRefItemRequestBuilder {
        return new WithRefItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
