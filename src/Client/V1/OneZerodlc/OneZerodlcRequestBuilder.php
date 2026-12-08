<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc;

use MarketCanopy\Sdk\Client\V1\OneZerodlc\Brands\BrandsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\OneZerodlc\Campaigns\CampaignsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\OneZerodlc\Overview\OverviewRequestBuilder;
use MarketCanopy\Sdk\Client\V1\OneZerodlc\PaymentOptions\PaymentOptionsRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/10dlc
*/
class OneZerodlcRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The brands property
    */
    public function brands(): BrandsRequestBuilder {
        return new BrandsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The campaigns property
    */
    public function campaigns(): CampaignsRequestBuilder {
        return new CampaignsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The overview property
    */
    public function overview(): OverviewRequestBuilder {
        return new OverviewRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The paymentOptions property
    */
    public function paymentOptions(): PaymentOptionsRequestBuilder {
        return new PaymentOptionsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new OneZerodlcRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/10dlc');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
