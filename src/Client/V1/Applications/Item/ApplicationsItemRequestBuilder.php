<?php

namespace MarketCanopy\Sdk\Client\V1\Applications\Item;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ApplicationGetResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\V1\Applications\Item\Files\FilesRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/applications/{id}
*/
class ApplicationsItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The files property
    */
    public function files(): FilesRequestBuilder {
        return new FilesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new ApplicationsItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/applications/{id}{?populate*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns one application by id, including its questionnaire answers.Requires the API key permission `applications.get`.
     * @param ApplicationsItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ApplicationGetResponse|null>
     * @throws Exception
    */
    public function get(?ApplicationsItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ApplicationGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns one application by id, including its questionnaire answers.Requires the API key permission `applications.get`.
     * @param ApplicationsItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ApplicationsItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ApplicationsItemRequestBuilder
    */
    public function withUrl(string $rawUrl): ApplicationsItemRequestBuilder {
        return new ApplicationsItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
