<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Item\Avatar;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\AvatarImageUrlResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/contacts/{id}/avatar
*/
class AvatarRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new AvatarRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contacts/{id}/avatar{?redirect*,v*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Redirects (302) to a short-lived storage URL for the avatar, or returns that URL as JSON when `redirect=false`. This is the stable link carried by `avatarUrl` on contact responses; the storage URL behind it expires and must not be cached in its place.
     * @param AvatarRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<AvatarImageUrlResponse|null>
     * @throws Exception
    */
    public function get(?AvatarRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [AvatarImageUrlResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Redirects (302) to a short-lived storage URL for the avatar, or returns that URL as JSON when `redirect=false`. This is the stable link carried by `avatarUrl` on contact responses; the storage URL behind it expires and must not be cached in its place.
     * @param AvatarRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?AvatarRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return AvatarRequestBuilder
    */
    public function withUrl(string $rawUrl): AvatarRequestBuilder {
        return new AvatarRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
