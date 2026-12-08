<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Numbers;

use MarketCanopy\Sdk\Client\V1\Voip\Numbers\Countries\CountriesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Numbers\Item\WithPhoneNumberItemRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Numbers\Orders\OrdersRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Numbers\PurchaseContext\PurchaseContextRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Numbers\Regions\RegionsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Numbers\Search\SearchRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/voip/numbers
*/
class NumbersRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The countries property
    */
    public function countries(): CountriesRequestBuilder {
        return new CountriesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The orders property
    */
    public function orders(): OrdersRequestBuilder {
        return new OrdersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The purchaseContext property
    */
    public function purchaseContext(): PurchaseContextRequestBuilder {
        return new PurchaseContextRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The regions property
    */
    public function regions(): RegionsRequestBuilder {
        return new RegionsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The search property
    */
    public function search(): SearchRequestBuilder {
        return new SearchRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.voip.numbers.item collection
     * @param string $phoneNumberId Phone number ID
     * @return WithPhoneNumberItemRequestBuilder
    */
    public function byPhoneNumberId(string $phoneNumberId): WithPhoneNumberItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['phoneNumberId'] = $phoneNumberId;
        return new WithPhoneNumberItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new NumbersRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/voip/numbers');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
