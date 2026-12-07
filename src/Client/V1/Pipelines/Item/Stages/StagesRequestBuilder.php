<?php

namespace MarketCanopy\Sdk\Client\V1\Pipelines\Item\Stages;

use MarketCanopy\Sdk\Client\V1\Pipelines\Item\Stages\Item\WithStageKeyItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/pipelines/{id}/stages
*/
class StagesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.pipelines.item.stages.item collection
     * @param string $stageKey System stage key
     * @return WithStageKeyItemRequestBuilder
    */
    public function byStageKey(string $stageKey): WithStageKeyItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['stageKey'] = $stageKey;
        return new WithStageKeyItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new StagesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/pipelines/{id}/stages');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
