<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ConversationResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\UpdateConversationDto;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Block\BlockRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Close\CloseRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\EmailReply\EmailReplyRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\HandBackToAgent\HandBackToAgentRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Macros\MacrosRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Merge\MergeRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\MergeCandidates\MergeCandidatesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Messages\MessagesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Notes\NotesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Pin\PinRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Promote\PromoteRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Read\ReadRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Reopen\ReopenRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\SideConversations\SideConversationsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Split\SplitRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Triage\TriageRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Unblock\UnblockRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Unpin\UnpinRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Unread\UnreadRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/conversations/{conversation-id}
*/
class ConversationItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The block property
    */
    public function block(): BlockRequestBuilder {
        return new BlockRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The close property
    */
    public function close(): CloseRequestBuilder {
        return new CloseRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The emailReply property
    */
    public function emailReply(): EmailReplyRequestBuilder {
        return new EmailReplyRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The handBackToAgent property
    */
    public function handBackToAgent(): HandBackToAgentRequestBuilder {
        return new HandBackToAgentRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The macros property
    */
    public function macros(): MacrosRequestBuilder {
        return new MacrosRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The merge property
    */
    public function merge(): MergeRequestBuilder {
        return new MergeRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The mergeCandidates property
    */
    public function mergeCandidates(): MergeCandidatesRequestBuilder {
        return new MergeCandidatesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The messages property
    */
    public function messages(): MessagesRequestBuilder {
        return new MessagesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The notes property
    */
    public function notes(): NotesRequestBuilder {
        return new NotesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pin property
    */
    public function pin(): PinRequestBuilder {
        return new PinRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The promote property
    */
    public function promote(): PromoteRequestBuilder {
        return new PromoteRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The read property
    */
    public function read(): ReadRequestBuilder {
        return new ReadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The reopen property
    */
    public function reopen(): ReopenRequestBuilder {
        return new ReopenRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sideConversations property
    */
    public function sideConversations(): SideConversationsRequestBuilder {
        return new SideConversationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The split property
    */
    public function split(): SplitRequestBuilder {
        return new SplitRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The triage property
    */
    public function triage(): TriageRequestBuilder {
        return new TriageRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unblock property
    */
    public function unblock(): UnblockRequestBuilder {
        return new UnblockRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unpin property
    */
    public function unpin(): UnpinRequestBuilder {
        return new UnpinRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unread property
    */
    public function unread(): UnreadRequestBuilder {
        return new UnreadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new ConversationItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/conversations/{conversation%2Did}{?populateCustomerOrganization*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Soft-deletes the thread by stamping deletedAt. The record is retained and excluded from listings rather than erased.Requires the API key permission `conversations.delete`.
     * @param ConversationItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ConversationResponse|null>
     * @throws Exception
    */
    public function delete(?ConversationItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toDeleteRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ConversationResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns a single conversation thread with its metadata. Messages within the thread are retrieved through the messages routes.Requires the API key permission `conversations.get`.
     * @param ConversationItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ConversationResponse|null>
     * @throws Exception
    */
    public function get(?ConversationItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ConversationResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Updates thread-level metadata such as subject, assignee or tags. Does not change read, pinned or closed state, which have dedicated routes.Requires the API key permission `conversations.patch`.
     * @param UpdateConversationDto $body The request body
     * @param ConversationItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ConversationResponse|null>
     * @throws Exception
    */
    public function patch(UpdateConversationDto $body, ?ConversationItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPatchRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ConversationResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Soft-deletes the thread by stamping deletedAt. The record is retained and excluded from listings rather than erased.Requires the API key permission `conversations.delete`.
     * @param ConversationItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toDeleteRequestInformation(?ConversationItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::DELETE;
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
     * Returns a single conversation thread with its metadata. Messages within the thread are retrieved through the messages routes.Requires the API key permission `conversations.get`.
     * @param ConversationItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ConversationItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Updates thread-level metadata such as subject, assignee or tags. Does not change read, pinned or closed state, which have dedicated routes.Requires the API key permission `conversations.patch`.
     * @param UpdateConversationDto $body The request body
     * @param ConversationItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(UpdateConversationDto $body, ?ConversationItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::PATCH;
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
     * @return ConversationItemRequestBuilder
    */
    public function withUrl(string $rawUrl): ConversationItemRequestBuilder {
        return new ConversationItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
