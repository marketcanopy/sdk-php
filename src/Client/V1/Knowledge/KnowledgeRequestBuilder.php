<?php

namespace MarketCanopy\Sdk\Client\V1\Knowledge;

use MarketCanopy\Sdk\Client\V1\Knowledge\Articles\ArticlesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Knowledge\Collections\CollectionsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Knowledge\Tags\TagsRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/knowledge
*/
class KnowledgeRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The articles property
    */
    public function articles(): ArticlesRequestBuilder {
        return new ArticlesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The collections property
    */
    public function collections(): CollectionsRequestBuilder {
        return new CollectionsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tags property
    */
    public function tags(): TagsRequestBuilder {
        return new TagsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new KnowledgeRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/knowledge');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
