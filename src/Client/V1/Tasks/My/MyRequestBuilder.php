<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\My;

use MarketCanopy\Sdk\Client\V1\Tasks\My\Counts\CountsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Tasks\My\Upcoming\UpcomingRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/tasks/my
*/
class MyRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The counts property
    */
    public function counts(): CountsRequestBuilder {
        return new CountsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The upcoming property
    */
    public function upcoming(): UpcomingRequestBuilder {
        return new UpcomingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new MyRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/tasks/my');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
