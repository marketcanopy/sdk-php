<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\Entity\Item;

use MarketCanopy\Sdk\Client\V1\Tasks\Entity\Item\Item\WithRefItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/tasks/entity/{refType}
*/
class WithRefTypeItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.tasks.entity.item.item collection
     * @param string $refId Reference id (ObjectId)
     * @return WithRefItemRequestBuilder
    */
    public function byRefId(string $refId): WithRefItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['refId'] = $refId;
        return new WithRefItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new WithRefTypeItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/tasks/entity/{refType}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
