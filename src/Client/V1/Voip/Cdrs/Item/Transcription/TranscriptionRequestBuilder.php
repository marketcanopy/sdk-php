<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Cdrs\Item\Transcription;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\CdrTranscriptionGetResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/voip/cdrs/{id}/transcription
*/
class TranscriptionRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new TranscriptionRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/voip/cdrs/{id}/transcription');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Source-shaped rather than voicemail- or agent-shaped: a call may carry a voicemail transcript, an agent-call transcript, or neither. Returns 200 with an empty source list when a call has nothing transcribed — that is a normal state, not an error.Requires the API key permission `cdrs.get`.
     * @param TranscriptionRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CdrTranscriptionGetResponse|null>
     * @throws Exception
    */
    public function get(?TranscriptionRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CdrTranscriptionGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Source-shaped rather than voicemail- or agent-shaped: a call may carry a voicemail transcript, an agent-call transcript, or neither. Returns 200 with an empty source list when a call has nothing transcribed — that is a normal state, not an error.Requires the API key permission `cdrs.get`.
     * @param TranscriptionRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?TranscriptionRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return TranscriptionRequestBuilder
    */
    public function withUrl(string $rawUrl): TranscriptionRequestBuilder {
        return new TranscriptionRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
