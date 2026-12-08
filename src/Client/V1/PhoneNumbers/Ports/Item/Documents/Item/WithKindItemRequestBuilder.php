<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports\Item\Documents\Item;

use MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports\Item\Documents\Item\DownloadUrl\DownloadUrlRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/phone-numbers/ports/{id}/documents/{kind}
*/
class WithKindItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The downloadUrl property
    */
    public function downloadUrl(): DownloadUrlRequestBuilder {
        return new DownloadUrlRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithKindItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/phone-numbers/ports/{id}/documents/{kind}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
