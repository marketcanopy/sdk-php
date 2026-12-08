<?php

namespace MarketCanopy\Sdk\Client\V1\FieldSets\PrefillSources;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\PrefillSourcesResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/field-sets/prefill-sources
*/
class PrefillSourcesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new PrefillSourcesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/field-sets/prefill-sources');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Static catalogue of the origin contexts prefill rules resolve against (ADR-0058). `leadAnswers` is a free-form root: its leaves are the answer keys of the field set that produced the lead, so a typed path under it is accepted and not listed.Requires the API key permission `field_sets.get`.
     * @param PrefillSourcesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PrefillSourcesResponse|null>
     * @throws Exception
    */
    public function get(?PrefillSourcesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [PrefillSourcesResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Static catalogue of the origin contexts prefill rules resolve against (ADR-0058). `leadAnswers` is a free-form root: its leaves are the answer keys of the field set that produced the lead, so a typed path under it is accepted and not listed.Requires the API key permission `field_sets.get`.
     * @param PrefillSourcesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?PrefillSourcesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return PrefillSourcesRequestBuilder
    */
    public function withUrl(string $rawUrl): PrefillSourcesRequestBuilder {
        return new PrefillSourcesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
