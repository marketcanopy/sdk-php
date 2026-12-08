<?php

namespace MarketCanopy\Sdk\Client\V1\Pipelines\Item\Stages\Item\Presentation;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\StagePresentationOverrideDto;
use MarketCanopy\Sdk\Client\Models\StagePresentationOverrideEnvelope;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/pipelines/{id}/stages/{stageKey}/presentation
*/
class PresentationRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new PresentationRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/pipelines/{id}/stages/{stageKey}/presentation');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Label, order and cosmetics only. `category` is behaviour — the task board derives `Task.status` from it — so it is not overridable.Requires the API key permission `stages.patch`.
     * @param StagePresentationOverrideDto $body The request body
     * @param PresentationRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<StagePresentationOverrideEnvelope|null>
     * @throws Exception
    */
    public function patch(StagePresentationOverrideDto $body, ?PresentationRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPatchRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [StagePresentationOverrideEnvelope::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Label, order and cosmetics only. `category` is behaviour — the task board derives `Task.status` from it — so it is not overridable.Requires the API key permission `stages.patch`.
     * @param StagePresentationOverrideDto $body The request body
     * @param PresentationRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(StagePresentationOverrideDto $body, ?PresentationRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::PATCH;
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
     * @return PresentationRequestBuilder
    */
    public function withUrl(string $rawUrl): PresentationRequestBuilder {
        return new PresentationRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
