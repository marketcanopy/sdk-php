<?php

namespace MarketCanopy\Sdk\Client\V1\Blogs;

use MarketCanopy\Sdk\Client\V1\Blogs\Item\WithBlogItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/blogs
*/
class BlogsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.blogs.item collection
     * @param string $blogId Unique identifier of the item
     * @return WithBlogItemRequestBuilder
    */
    public function byBlogId(string $blogId): WithBlogItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['blogId'] = $blogId;
        return new WithBlogItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new BlogsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/blogs');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
