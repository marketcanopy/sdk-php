<?php

namespace MarketCanopy\Sdk\Client\V1\Policies;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\PoliciesListResponse;
use MarketCanopy\Sdk\Client\V1\Policies\Item\PoliciesItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/policies
*/
class PoliciesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.policies.item collection
     * @param string $id Policy ID
     * @return PoliciesItemRequestBuilder
    */
    public function byId(string $id): PoliciesItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new PoliciesItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new PoliciesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/policies{?applicationId*,contactId*,customerOrganizationId*,dateFrom*,dateTo*,expirationDateFrom*,expirationDateTo*,filterId*,followUp*,limit*,page*,policyNumber*,populate*,quoteId*,renewalOwnerId*,renewalStage*,renewingWithinDays*,search*,sortBy*,sortOrder*,status*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Requires the API key permission `policies.get`.
     * @param PoliciesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PoliciesListResponse|null>
     * @throws Exception
    */
    public function get(?PoliciesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [PoliciesListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Requires the API key permission `policies.get`.
     * @param PoliciesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?PoliciesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return PoliciesRequestBuilder
    */
    public function withUrl(string $rawUrl): PoliciesRequestBuilder {
        return new PoliciesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
