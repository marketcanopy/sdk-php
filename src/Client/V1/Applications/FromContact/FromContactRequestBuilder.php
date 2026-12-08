<?php

namespace MarketCanopy\Sdk\Client\V1\Applications\FromContact;

use MarketCanopy\Sdk\Client\V1\Applications\FromContact\Item\WithContactItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/applications/from-contact
*/
class FromContactRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.applications.fromContact.item collection
     * @param string $contactId Contact ID to create the application from
     * @return WithContactItemRequestBuilder
    */
    public function byContactId(string $contactId): WithContactItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['contactId'] = $contactId;
        return new WithContactItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new FromContactRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/applications/from-contact');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
