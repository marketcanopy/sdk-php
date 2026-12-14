<?php

namespace MarketCanopy\Sdk\Client\V1\ContactSources;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ContactSource;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\V1\ContactSources\Item\WithModuleSlugItemRequestBuilder;
use MarketCanopy\Sdk\Client\V1\ContactSources\Syncs\SyncsRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/contact-sources
*/
class ContactSourcesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The syncs property
    */
    public function syncs(): SyncsRequestBuilder {
        return new SyncsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.contactSources.item collection
     * @param string $moduleSlug Unique identifier of the item
     * @return WithModuleSlugItemRequestBuilder
    */
    public function byModuleSlug(string $moduleSlug): WithModuleSlugItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['moduleSlug'] = $moduleSlug;
        return new WithModuleSlugItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ContactSourcesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contact-sources');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Requires the API key permission `contacts.get`.
     * @param ContactSourcesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<array<ContactSource>|null>
     * @throws Exception
    */
    public function get(?ContactSourcesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendCollectionAsync($requestInfo, [ContactSource::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Requires the API key permission `contacts.get`.
     * @param ContactSourcesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ContactSourcesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ContactSourcesRequestBuilder
    */
    public function withUrl(string $rawUrl): ContactSourcesRequestBuilder {
        return new ContactSourcesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
