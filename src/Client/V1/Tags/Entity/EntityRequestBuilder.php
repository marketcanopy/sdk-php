<?php

namespace MarketCanopy\Sdk\Client\V1\Tags\Entity;

use MarketCanopy\Sdk\Client\V1\Tags\Entity\Item\WithEntityTypeItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/tags/entity
*/
class EntityRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.tags.entity.item collection
     * @param string $entityType Unique identifier of the item
     * @return WithEntityTypeItemRequestBuilder
    */
    public function byEntityType(string $entityType): WithEntityTypeItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['entityType'] = $entityType;
        return new WithEntityTypeItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new EntityRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/tags/entity');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
