<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports\Item\Documents;

use MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports\Item\Documents\Item\WithKindItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/phone-numbers/ports/{id}/documents
*/
class DocumentsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.phoneNumbers.ports.item.documents.item collection
     * @param string $kind Unique identifier of the item
     * @return WithKindItemRequestBuilder
    */
    public function byKind(string $kind): WithKindItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['kind'] = $kind;
        return new WithKindItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new DocumentsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/phone-numbers/ports/{id}/documents');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
