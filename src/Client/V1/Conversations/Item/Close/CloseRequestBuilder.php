<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Close;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\CloseConversationDto;
use MarketCanopy\Sdk\Client\Models\ConversationResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/conversations/{conversation-id}/close
*/
class CloseRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new CloseRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/conversations/{conversation%2Did}/close{?populateCustomerOrganization*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Closes the thread, stamping closedAt and closedByUserId. By default this RESOLVES the thread (ticketStatus "solved"), which an inbound customer reply reopens by itself. Pass `terminal: true` to close it permanently (ticketStatus "closed") so no customer message can revive it — only an agent, via reopen. Neither deletes the thread.Requires the API key permission `conversations.patch`.
     * @param CloseConversationDto $body The request body
     * @param CloseRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ConversationResponse|null>
     * @throws Exception
    */
    public function post(CloseConversationDto $body, ?CloseRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ConversationResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Closes the thread, stamping closedAt and closedByUserId. By default this RESOLVES the thread (ticketStatus "solved"), which an inbound customer reply reopens by itself. Pass `terminal: true` to close it permanently (ticketStatus "closed") so no customer message can revive it — only an agent, via reopen. Neither deletes the thread.Requires the API key permission `conversations.patch`.
     * @param CloseConversationDto $body The request body
     * @param CloseRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CloseConversationDto $body, ?CloseRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return CloseRequestBuilder
    */
    public function withUrl(string $rawUrl): CloseRequestBuilder {
        return new CloseRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
