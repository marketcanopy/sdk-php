<?php

namespace MarketCanopy\Sdk\Client\V1\Voip;

use MarketCanopy\Sdk\Client\V1\Voip\Calls\CallsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Cdrs\CdrsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Faxes\FaxesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Numbers\NumbersRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Voicemails\VoicemailsRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/voip
*/
class VoipRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The calls property
    */
    public function calls(): CallsRequestBuilder {
        return new CallsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The cdrs property
    */
    public function cdrs(): CdrsRequestBuilder {
        return new CdrsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The faxes property
    */
    public function faxes(): FaxesRequestBuilder {
        return new FaxesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The numbers property
    */
    public function numbers(): NumbersRequestBuilder {
        return new NumbersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The voicemails property
    */
    public function voicemails(): VoicemailsRequestBuilder {
        return new VoicemailsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new VoipRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/voip');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
