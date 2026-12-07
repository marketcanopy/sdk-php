<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\ByApplication;

use MarketCanopy\Sdk\Client\V1\Contacts\ByApplication\Item\WithApplicationItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/contacts/by-application
*/
class ByApplicationRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.contacts.byApplication.item collection
     * @param string $applicationId Application id
     * @return WithApplicationItemRequestBuilder
    */
    public function byApplicationId(string $applicationId): WithApplicationItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['applicationId'] = $applicationId;
        return new WithApplicationItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ByApplicationRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contacts/by-application');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
