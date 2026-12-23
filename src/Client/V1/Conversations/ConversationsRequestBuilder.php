<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ConversationsListResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\V1\Conversations\Counts\CountsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Email\EmailRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\ConversationItemRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Messages\MessagesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\MyNumber\MyNumberRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\UnreadCount\UnreadCountRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/conversations
*/
class ConversationsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The counts property
    */
    public function counts(): CountsRequestBuilder {
        return new CountsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The email property
    */
    public function email(): EmailRequestBuilder {
        return new EmailRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The messages property
    */
    public function messages(): MessagesRequestBuilder {
        return new MessagesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The myNumber property
    */
    public function myNumber(): MyNumberRequestBuilder {
        return new MyNumberRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unreadCount property
    */
    public function unreadCount(): UnreadCountRequestBuilder {
        return new UnreadCountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.conversations.item collection
     * @param string $conversationId Conversation thread id
     * @return ConversationItemRequestBuilder
    */
    public function byConversationId(string $conversationId): ConversationItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['conversation%2Did'] = $conversationId;
        return new ConversationItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ConversationsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/conversations{?aggregateFor*,aggregateId*,assignedUserId*,commentPostId*,comments*,contactEmail*,contactFirstName*,contactLastName*,contactPhone*,createdAfter*,createdBefore*,customerOrganizationId*,customerPhoneE164*,dateFrom*,dateTo*,email*,evaluatorKey*,evaluatorOutcome*,handoverState*,hasTicket*,hasUnread*,limit*,liveChat*,needsFollowUp*,page*,populateCustomerOrganization*,priority*,refId*,refType*,search*,sortBy*,sortOrder*,status*,tag*,ticketStatus*,type*,unassigned*,updatedAfter*,updatedBefore*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists conversation threads for the current organization with filtering, pagination and sort. Returns thread-level records; message bodies are fetched per thread.Requires the API key permission `conversations.get`.
     * @param ConversationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ConversationsListResponse|null>
     * @throws Exception
    */
    public function get(?ConversationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ConversationsListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists conversation threads for the current organization with filtering, pagination and sort. Returns thread-level records; message bodies are fetched per thread.Requires the API key permission `conversations.get`.
     * @param ConversationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ConversationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ConversationsRequestBuilder
    */
    public function withUrl(string $rawUrl): ConversationsRequestBuilder {
        return new ConversationsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
