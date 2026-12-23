<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Counts;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ConversationAssignmentCountsResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/conversations/counts
*/
class CountsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new CountsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/conversations/counts{?aggregateFor*,aggregateId*,assignedUserId*,commentPostId*,comments*,contactEmail*,contactFirstName*,contactLastName*,contactPhone*,createdAfter*,createdBefore*,customerOrganizationId*,customerPhoneE164*,dateFrom*,dateTo*,email*,evaluatorKey*,evaluatorOutcome*,handoverState*,hasTicket*,hasUnread*,limit*,liveChat*,needsFollowUp*,page*,populateCustomerOrganization*,priority*,refId*,refType*,search*,sortBy*,sortOrder*,status*,tag*,ticketStatus*,type*,unassigned*,updatedAfter*,updatedBefore*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns thread counts grouped by assignee, for inbox filter chips. Distinct from unread-count, which is scoped to the calling user.Requires the API key permission `conversations.get`.
     * @param CountsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ConversationAssignmentCountsResponse|null>
     * @throws Exception
    */
    public function get(?CountsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ConversationAssignmentCountsResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns thread counts grouped by assignee, for inbox filter chips. Distinct from unread-count, which is scoped to the calling user.Requires the API key permission `conversations.get`.
     * @param CountsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?CountsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return CountsRequestBuilder
    */
    public function withUrl(string $rawUrl): CountsRequestBuilder {
        return new CountsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
