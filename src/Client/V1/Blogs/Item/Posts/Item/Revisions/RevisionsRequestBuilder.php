<?php

namespace MarketCanopy\Sdk\Client\V1\Blogs\Item\Posts\Item\Revisions;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\BlogPostRevisionsResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\V1\Blogs\Item\Posts\Item\Revisions\Item\WithRevisionItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/blogs/{blogId}/posts/{postId}/revisions
*/
class RevisionsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.blogs.item.posts.item.revisions.item collection
     * @param string $revisionId Unique identifier of the item
     * @return WithRevisionItemRequestBuilder
    */
    public function byRevisionId(string $revisionId): WithRevisionItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['revisionId'] = $revisionId;
        return new WithRevisionItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new RevisionsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/blogs/{blogId}/posts/{postId}/revisions');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Requires the API key permission `blogs.get`.
     * @param RevisionsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<BlogPostRevisionsResponse|null>
     * @throws Exception
    */
    public function get(?RevisionsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [BlogPostRevisionsResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Requires the API key permission `blogs.get`.
     * @param RevisionsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?RevisionsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return RevisionsRequestBuilder
    */
    public function withUrl(string $rawUrl): RevisionsRequestBuilder {
        return new RevisionsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
