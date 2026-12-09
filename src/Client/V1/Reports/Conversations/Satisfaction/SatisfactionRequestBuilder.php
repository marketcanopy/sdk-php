<?php

namespace MarketCanopy\Sdk\Client\V1\Reports\Conversations\Satisfaction;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ConversationSatisfactionListResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/reports/conversations/satisfaction
*/
class SatisfactionRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new SatisfactionRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/reports/conversations/satisfaction{?from*,limit*,maxScore*,page*,timezone*,to*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * ADR 0681. `maxScore` keeps the conversations whose rating or AI score is at most that value.Requires the API key permission `reports.get`.
     * @param SatisfactionRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ConversationSatisfactionListResponse|null>
     * @throws Exception
    */
    public function get(?SatisfactionRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ConversationSatisfactionListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * ADR 0681. `maxScore` keeps the conversations whose rating or AI score is at most that value.Requires the API key permission `reports.get`.
     * @param SatisfactionRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?SatisfactionRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return SatisfactionRequestBuilder
    */
    public function withUrl(string $rawUrl): SatisfactionRequestBuilder {
        return new SatisfactionRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
