<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Item\Merge;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ContactResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\MergeContact;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/contacts/{id}/merge
*/
class MergeRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new MergeRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contacts/{id}/merge');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * One-way merge (ADR-0089): `:id` is the surviving base contact and `mergeeId` is tombstoned into it. Base fields win, blanks fill from the mergee, and identities + conversations move to the base. Optional `overwrite` fields are re-patched onto the base afterwards.
     * @param MergeContact $body The request body
     * @param MergeRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ContactResponse|null>
     * @throws Exception
    */
    public function post(MergeContact $body, ?MergeRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ContactResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * One-way merge (ADR-0089): `:id` is the surviving base contact and `mergeeId` is tombstoned into it. Base fields win, blanks fill from the mergee, and identities + conversations move to the base. Optional `overwrite` fields are re-patched onto the base afterwards.
     * @param MergeContact $body The request body
     * @param MergeRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(MergeContact $body, ?MergeRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return MergeRequestBuilder
    */
    public function withUrl(string $rawUrl): MergeRequestBuilder {
        return new MergeRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
