<?php

namespace MarketCanopy\Sdk\Client\V1\Tags\Entity\Item\Item;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ApplyTagsDto;
use MarketCanopy\Sdk\Client\Models\EntityTagsListResponse;
use MarketCanopy\Sdk\Client\Models\EntityTagsPaginatedListResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\V1\Tags\Entity\Item\Item\Item\WithTagItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/tags/entity/{entityType}/{entityId}
*/
class WithEntityItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.tags.entity.item.item.item collection
     * @param string $tagId Tag id (ObjectId)
     * @return WithTagItemRequestBuilder
    */
    public function byTagId(string $tagId): WithTagItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['tagId'] = $tagId;
        return new WithTagItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new WithEntityItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/tags/entity/{entityType}/{entityId}{?dateFrom*,dateTo*,limit*,page*,populate*,search*,sortBy*,sortOrder*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Requires the API key permission `tags.get`.
     * @param WithEntityItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<EntityTagsPaginatedListResponse|null>
     * @throws Exception
    */
    public function get(?WithEntityItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [EntityTagsPaginatedListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Requires the API key permission `tags.create`.
     * @param ApplyTagsDto $body The request body
     * @param WithEntityItemRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<EntityTagsListResponse|null>
     * @throws Exception
    */
    public function post(ApplyTagsDto $body, ?WithEntityItemRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [EntityTagsListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Requires the API key permission `tags.get`.
     * @param WithEntityItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?WithEntityItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Requires the API key permission `tags.create`.
     * @param ApplyTagsDto $body The request body
     * @param WithEntityItemRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(ApplyTagsDto $body, ?WithEntityItemRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return WithEntityItemRequestBuilder
    */
    public function withUrl(string $rawUrl): WithEntityItemRequestBuilder {
        return new WithEntityItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
