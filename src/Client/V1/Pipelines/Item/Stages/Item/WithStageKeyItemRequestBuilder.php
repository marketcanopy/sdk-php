<?php

namespace MarketCanopy\Sdk\Client\V1\Pipelines\Item\Stages\Item;

use MarketCanopy\Sdk\Client\V1\Pipelines\Item\Stages\Item\Presentation\PresentationRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/pipelines/{id}/stages/{stageKey}
*/
class WithStageKeyItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The presentation property
    */
    public function presentation(): PresentationRequestBuilder {
        return new PresentationRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithStageKeyItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/pipelines/{id}/stages/{stageKey}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
