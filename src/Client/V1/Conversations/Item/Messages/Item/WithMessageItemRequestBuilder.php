<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Messages\Item;

use MarketCanopy\Sdk\Client\V1\Conversations\Item\Messages\Item\Translation\TranslationRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/conversations/{conversation-id}/messages/{messageId}
*/
class WithMessageItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The translation property
    */
    public function translation(): TranslationRequestBuilder {
        return new TranslationRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithMessageItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/conversations/{conversation%2Did}/messages/{messageId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
