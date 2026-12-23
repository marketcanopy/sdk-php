<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\SideConversations;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\SideConversationDetailResponse;
use MarketCanopy\Sdk\Client\Models\SideConversationListResponse;
use MarketCanopy\Sdk\Client\Models\StartSideConversation;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\SideConversations\Item\WithSideConversationItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/conversations/{conversation-id}/side-conversations
*/
class SideConversationsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.conversations.item.sideConversations.item collection
     * @param string $sideConversationId Side conversation id
     * @return WithSideConversationItemRequestBuilder
    */
    public function bySideConversationId(string $sideConversationId): WithSideConversationItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['sideConversationId'] = $sideConversationId;
        return new WithSideConversationItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new SideConversationsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/conversations/{conversation%2Did}/side-conversations');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Email threads staff started with someone other than the customer, newest activity first. The customer never sees them.Requires the API key permission `conversations.get`.
     * @param SideConversationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<SideConversationListResponse|null>
     * @throws Exception
    */
    public function get(?SideConversationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [SideConversationListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Emails someone other than the customer about this ticket. Their replies come back to the ticket’s side conversations and never reach the customer.Requires the API key permission `conversations.create`.
     * @param StartSideConversation $body The request body
     * @param SideConversationsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<SideConversationDetailResponse|null>
     * @throws Exception
    */
    public function post(StartSideConversation $body, ?SideConversationsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '409' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [SideConversationDetailResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Email threads staff started with someone other than the customer, newest activity first. The customer never sees them.Requires the API key permission `conversations.get`.
     * @param SideConversationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?SideConversationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Emails someone other than the customer about this ticket. Their replies come back to the ticket’s side conversations and never reach the customer.Requires the API key permission `conversations.create`.
     * @param StartSideConversation $body The request body
     * @param SideConversationsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(StartSideConversation $body, ?SideConversationsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return SideConversationsRequestBuilder
    */
    public function withUrl(string $rawUrl): SideConversationsRequestBuilder {
        return new SideConversationsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
