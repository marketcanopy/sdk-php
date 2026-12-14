<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Item\Timeline;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ContactTimelineResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/contacts/{id}/timeline
*/
class TimelineRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new TimelineRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contacts/{id}/timeline{?before*,direction*,limit*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Every interaction with this contact, newest first: calls, meetings, notes and other activities, texts, chats and email messages on the contact's conversations, emails sent to the contact, and tasks linked to it. Each item has a kind, a direction (inbound, outbound or internal), a time, a short preview and a ref to open it. Page with `before` = the previous page's `nextBefore`; filter with `direction`.Requires the API key permissions `contacts.get` and `conversations.get`.
     * @param TimelineRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ContactTimelineResponse|null>
     * @throws Exception
    */
    public function get(?TimelineRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ContactTimelineResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Every interaction with this contact, newest first: calls, meetings, notes and other activities, texts, chats and email messages on the contact's conversations, emails sent to the contact, and tasks linked to it. Each item has a kind, a direction (inbound, outbound or internal), a time, a short preview and a ref to open it. Page with `before` = the previous page's `nextBefore`; filter with `direction`.Requires the API key permissions `contacts.get` and `conversations.get`.
     * @param TimelineRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?TimelineRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return TimelineRequestBuilder
    */
    public function withUrl(string $rawUrl): TimelineRequestBuilder {
        return new TimelineRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
