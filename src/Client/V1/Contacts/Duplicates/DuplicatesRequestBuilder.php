<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Duplicates;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ContactDuplicatePairsListResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\V1\Contacts\Duplicates\Item\WithPairItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/contacts/duplicates
*/
class DuplicatesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.contacts.duplicates.item collection
     * @param string $pairId Duplicate pair id
     * @return WithPairItemRequestBuilder
    */
    public function byPairId(string $pairId): WithPairItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['pairId'] = $pairId;
        return new WithPairItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new DuplicatesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contacts/duplicates{?dateFrom*,dateTo*,limit*,page*,search*,sortBy*,sortOrder*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Open pairs of contacts that may be the same person: the same email, the same phone, or the same full name with the same company or company email domain. Newest first. Each pair carries both contacts for a side-by-side review.Requires the API key permission `contacts.get`.
     * @param DuplicatesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ContactDuplicatePairsListResponse|null>
     * @throws Exception
    */
    public function get(?DuplicatesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ContactDuplicatePairsListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Open pairs of contacts that may be the same person: the same email, the same phone, or the same full name with the same company or company email domain. Newest first. Each pair carries both contacts for a side-by-side review.Requires the API key permission `contacts.get`.
     * @param DuplicatesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?DuplicatesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return DuplicatesRequestBuilder
    */
    public function withUrl(string $rawUrl): DuplicatesRequestBuilder {
        return new DuplicatesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
