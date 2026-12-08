<?php

namespace MarketCanopy\Sdk\Client\V1\FieldSets;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\CreateFieldSet;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\FieldSetGetResponse;
use MarketCanopy\Sdk\Client\Models\FieldSetsListResponse;
use MarketCanopy\Sdk\Client\V1\FieldSets\Item\FieldSetsItemRequestBuilder;
use MarketCanopy\Sdk\Client\V1\FieldSets\PrefillSources\PrefillSourcesRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/field-sets
*/
class FieldSetsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The prefillSources property
    */
    public function prefillSources(): PrefillSourcesRequestBuilder {
        return new PrefillSourcesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.fieldSets.item collection
     * @param string $id FieldSet ID
     * @return FieldSetsItemRequestBuilder
    */
    public function byId(string $id): FieldSetsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new FieldSetsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new FieldSetsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/field-sets{?dateFrom*,dateTo*,entityType*,include*,limit*,module*,organizationId*,page*,search*,sortBy*,sortOrder*,stageId*,status*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Requires the API key permission `field_sets.get`.
     * @param FieldSetsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<FieldSetsListResponse|null>
     * @throws Exception
    */
    public function get(?FieldSetsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [FieldSetsListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Requires the API key permission `field_sets.create`.
     * @param CreateFieldSet $body The request body
     * @param FieldSetsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<FieldSetGetResponse|null>
     * @throws Exception
    */
    public function post(CreateFieldSet $body, ?FieldSetsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [FieldSetGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Requires the API key permission `field_sets.get`.
     * @param FieldSetsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?FieldSetsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Requires the API key permission `field_sets.create`.
     * @param CreateFieldSet $body The request body
     * @param FieldSetsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CreateFieldSet $body, ?FieldSetsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return FieldSetsRequestBuilder
    */
    public function withUrl(string $rawUrl): FieldSetsRequestBuilder {
        return new FieldSetsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
