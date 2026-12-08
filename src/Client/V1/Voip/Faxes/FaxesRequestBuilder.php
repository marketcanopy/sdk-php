<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Faxes;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\SendVoipFax;
use MarketCanopy\Sdk\Client\Models\VoipFaxListResponse;
use MarketCanopy\Sdk\Client\Models\VoipFaxSendResponse;
use MarketCanopy\Sdk\Client\V1\Voip\Faxes\Item\FaxesItemRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Faxes\Limits\LimitsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Faxes\Stats\StatsRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/voip/faxes
*/
class FaxesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The limits property
    */
    public function limits(): LimitsRequestBuilder {
        return new LimitsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The stats property
    */
    public function stats(): StatsRequestBuilder {
        return new StatsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.voip.faxes.item collection
     * @param string $id Fax id
     * @return FaxesItemRequestBuilder
    */
    public function byId(string $id): FaxesItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new FaxesItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new FaxesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/voip/faxes{?dateFrom*,dateTo*,direction*,faxAccountRef*,limit*,page*,search*,sortBy*,sortOrder*,status*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Requires the API key permission `voip_faxes.get`.
     * @param FaxesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<VoipFaxListResponse|null>
     * @throws Exception
    */
    public function get(?FaxesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [VoipFaxListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Limits: at most 25 recipients and 10 attachments (PDF, TIFF, PNG or JPEG) adding up to at most 20 MB; a document over 50 pages fails at rendering. The rendered pages are held against the plan and balance before the fax is dialed, and a fax the plan cannot pay for fails with failureReason "Not enough fax pages left on your plan". A fax that fails after its pages were held is charged those pages. Without faxAccountRef the fax goes out from the organization's pay-as-you-go send-only box, created if absent.Requires the API key permission `voip_faxes.send`.
     * @param SendVoipFax $body The request body
     * @param FaxesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<VoipFaxSendResponse|null>
     * @throws Exception
    */
    public function post(SendVoipFax $body, ?FaxesRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '402' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [VoipFaxSendResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Requires the API key permission `voip_faxes.get`.
     * @param FaxesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?FaxesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Limits: at most 25 recipients and 10 attachments (PDF, TIFF, PNG or JPEG) adding up to at most 20 MB; a document over 50 pages fails at rendering. The rendered pages are held against the plan and balance before the fax is dialed, and a fax the plan cannot pay for fails with failureReason "Not enough fax pages left on your plan". A fax that fails after its pages were held is charged those pages. Without faxAccountRef the fax goes out from the organization's pay-as-you-go send-only box, created if absent.Requires the API key permission `voip_faxes.send`.
     * @param SendVoipFax $body The request body
     * @param FaxesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(SendVoipFax $body, ?FaxesRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return FaxesRequestBuilder
    */
    public function withUrl(string $rawUrl): FaxesRequestBuilder {
        return new FaxesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
