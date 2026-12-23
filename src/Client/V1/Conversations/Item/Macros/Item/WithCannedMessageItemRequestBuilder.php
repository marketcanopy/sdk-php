<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Macros\Item;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\RenderedConversationMacroGetResponse;
use MarketCanopy\Sdk\Client\V1\Conversations\Item\Macros\Item\Apply\ApplyRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/conversations/{conversation-id}/macros/{cannedMessageId}
*/
class WithCannedMessageItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The apply property
    */
    public function apply(): ApplyRequestBuilder {
        return new ApplyRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithCannedMessageItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/conversations/{conversation%2Did}/macros/{cannedMessageId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns the reply with its placeholders filled in from the contact, the ticket, the caller and the organization, and the ticket changes the macro makes. Changes nothing.Requires the API key permissions `conversations.get` and `canned_messages.get`.
     * @param WithCannedMessageItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<RenderedConversationMacroGetResponse|null>
     * @throws Exception
    */
    public function get(?WithCannedMessageItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [RenderedConversationMacroGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns the reply with its placeholders filled in from the contact, the ticket, the caller and the organization, and the ticket changes the macro makes. Changes nothing.Requires the API key permissions `conversations.get` and `canned_messages.get`.
     * @param WithCannedMessageItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?WithCannedMessageItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return WithCannedMessageItemRequestBuilder
    */
    public function withUrl(string $rawUrl): WithCannedMessageItemRequestBuilder {
        return new WithCannedMessageItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
