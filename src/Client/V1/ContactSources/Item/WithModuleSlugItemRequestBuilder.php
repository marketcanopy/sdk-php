<?php

namespace MarketCanopy\Sdk\Client\V1\ContactSources\Item;

use MarketCanopy\Sdk\Client\V1\ContactSources\Item\Description\DescriptionRequestBuilder;
use MarketCanopy\Sdk\Client\V1\ContactSources\Item\Import\ImportRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/contact-sources/{moduleSlug}
*/
class WithModuleSlugItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The description property
    */
    public function description(): DescriptionRequestBuilder {
        return new DescriptionRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The import property
    */
    public function import(): ImportRequestBuilder {
        return new ImportRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithModuleSlugItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contact-sources/{moduleSlug}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
