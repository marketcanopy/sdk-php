<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\HandBackToAgent;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ConversationResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/conversations/{conversation-id}/hand-back-to-agent
*/
class HandBackToAgentRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new HandBackToAgentRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/conversations/{conversation%2Did}/hand-back-to-agent{?populateCustomerOrganization*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Clears `agentHandoff`, so the agent its texting number or inbound address names answers the next customer message (ADR 0423 decision 4). Refused for a live chat and for a thread no agent answers.Requires the API key permission `conversations.patch`.
     * @param HandBackToAgentRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ConversationResponse|null>
     * @throws Exception
    */
    public function post(?HandBackToAgentRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ConversationResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Clears `agentHandoff`, so the agent its texting number or inbound address names answers the next customer message (ADR 0423 decision 4). Refused for a live chat and for a thread no agent answers.Requires the API key permission `conversations.patch`.
     * @param HandBackToAgentRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(?HandBackToAgentRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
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
     * @return HandBackToAgentRequestBuilder
    */
    public function withUrl(string $rawUrl): HandBackToAgentRequestBuilder {
        return new HandBackToAgentRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
