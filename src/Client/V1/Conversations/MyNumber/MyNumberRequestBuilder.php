<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\MyNumber;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\MyNumberTextsResponse;
use MarketCanopy\Sdk\Client\Models\UpdateMyNumberTexts;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/conversations/my-number
*/
class MyNumberRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new MyNumberRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/conversations/my-number');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns the caller's work number in the active organization and whether new text threads on it are private (the caller and admins) or visible to the team (ADR 0704). phoneNumberId is null when the caller has no work number.Requires the API key permission `conversations.get`.
     * @param MyNumberRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<MyNumberTextsResponse|null>
     * @throws Exception
    */
    public function get(?MyNumberRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [MyNumberTextsResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Sets whether new text threads on the caller's work number start private (the caller and admins) or visible to the team. Threads already on the number keep their own setting (ADR 0704).Requires the API key permission `conversations.patch`.
     * @param UpdateMyNumberTexts $body The request body
     * @param MyNumberRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<MyNumberTextsResponse|null>
     * @throws Exception
    */
    public function patch(UpdateMyNumberTexts $body, ?MyNumberRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPatchRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [MyNumberTextsResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns the caller's work number in the active organization and whether new text threads on it are private (the caller and admins) or visible to the team (ADR 0704). phoneNumberId is null when the caller has no work number.Requires the API key permission `conversations.get`.
     * @param MyNumberRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?MyNumberRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Sets whether new text threads on the caller's work number start private (the caller and admins) or visible to the team. Threads already on the number keep their own setting (ADR 0704).Requires the API key permission `conversations.patch`.
     * @param UpdateMyNumberTexts $body The request body
     * @param MyNumberRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(UpdateMyNumberTexts $body, ?MyNumberRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return MyNumberRequestBuilder
    */
    public function withUrl(string $rawUrl): MyNumberRequestBuilder {
        return new MyNumberRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
