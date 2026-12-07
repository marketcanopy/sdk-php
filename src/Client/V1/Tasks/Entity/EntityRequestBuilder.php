<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\Entity;

use MarketCanopy\Sdk\Client\V1\Tasks\Entity\Item\WithRefTypeItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/tasks/entity
*/
class EntityRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.tasks.entity.item collection
     * @param string $refType Reference type (e.g., lead, application)
     * @return WithRefTypeItemRequestBuilder
    */
    public function byRefType(string $refType): WithRefTypeItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['refType'] = $refType;
        return new WithRefTypeItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new EntityRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/tasks/entity');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
