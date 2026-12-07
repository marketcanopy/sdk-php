<?php

namespace MarketCanopy\Sdk\Client\V1\Tags\Entity\Item;

use MarketCanopy\Sdk\Client\V1\Tags\Entity\Item\Item\WithEntityItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/tags/entity/{entityType}
*/
class WithEntityTypeItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.tags.entity.item.item collection
     * @param string $entityId Entity id (ObjectId)
     * @return WithEntityItemRequestBuilder
    */
    public function byEntityId(string $entityId): WithEntityItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['entityId'] = $entityId;
        return new WithEntityItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new WithEntityTypeItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/tags/entity/{entityType}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
