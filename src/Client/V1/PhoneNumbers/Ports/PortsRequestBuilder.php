<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\CreatePhoneNumberPort;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\PhoneNumberPortGetResponse;
use MarketCanopy\Sdk\Client\Models\PhoneNumberPortsListResponse;
use MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports\Check\CheckRequestBuilder;
use MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports\Item\PortsItemRequestBuilder;
use MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports\Overview\OverviewRequestBuilder;
use MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports\PaymentOptions\PaymentOptionsRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/phone-numbers/ports
*/
class PortsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The check property
    */
    public function check(): CheckRequestBuilder {
        return new CheckRequestBuilder($this->pathParameters, $this->requestAdapter);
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
     * Gets an item from the MarketCanopy/Sdk/Client.v1.phoneNumbers.ports.item collection
     * @param string $id Number port id
     * @return PortsItemRequestBuilder
    */
    public function byId(string $id): PortsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new PortsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new PortsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/phone-numbers/ports{?dateFrom*,dateTo*,draft*,limit*,organizationId*,page*,search*,sortBy*,sortOrder*,status*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * List number ports (the active organization; every organization for reviewers)
     * @param PortsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PhoneNumberPortsListResponse|null>
     * @throws Exception
    */
    public function get(?PortsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [PhoneNumberPortsListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Create a port and submit it, charging its total to `payment` (omitted only when the total is zero), or save a draft with `?draft=true`
     * @param CreatePhoneNumberPort $body The request body
     * @param PortsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PhoneNumberPortGetResponse|null>
     * @throws Exception
    */
    public function post(CreatePhoneNumberPort $body, ?PortsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '409' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [PhoneNumberPortGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * List number ports (the active organization; every organization for reviewers)
     * @param PortsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?PortsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Create a port and submit it, charging its total to `payment` (omitted only when the total is zero), or save a draft with `?draft=true`
     * @param CreatePhoneNumberPort $body The request body
     * @param PortsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CreatePhoneNumberPort $body, ?PortsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return PortsRequestBuilder
    */
    public function withUrl(string $rawUrl): PortsRequestBuilder {
        return new PortsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
