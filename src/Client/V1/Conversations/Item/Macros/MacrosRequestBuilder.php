<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Macros;

use MarketCanopy\Sdk\Client\V1\Conversations\Item\Macros\Item\WithCannedMessageItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/conversations/{conversation-id}/macros
*/
class MacrosRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.conversations.item.macros.item collection
     * @param string $cannedMessageId Canned message id
     * @return WithCannedMessageItemRequestBuilder
    */
    public function byCannedMessageId(string $cannedMessageId): WithCannedMessageItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['cannedMessageId'] = $cannedMessageId;
        return new WithCannedMessageItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new MacrosRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/conversations/{conversation%2Did}/macros');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
