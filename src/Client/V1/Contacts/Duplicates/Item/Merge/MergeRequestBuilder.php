<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Duplicates\Item\Merge;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ContactResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\MergeContactDuplicate;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/contacts/duplicates/{pairId}/merge
*/
class MergeRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new MergeRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contacts/duplicates/{pairId}/merge');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Merges the pair into `survivorId` (one of its two contacts) with the one-way merge: the other contact's identities, conversations, activities and tags move to the survivor and it is kept as a tombstone. `keepFromMergee` names the fields whose value comes from the other contact.Requires the API key permission `contacts.update`.
     * @param MergeContactDuplicate $body The request body
     * @param MergeRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ContactResponse|null>
     * @throws Exception
    */
    public function post(MergeContactDuplicate $body, ?MergeRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '409' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ContactResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Merges the pair into `survivorId` (one of its two contacts) with the one-way merge: the other contact's identities, conversations, activities and tags move to the survivor and it is kept as a tombstone. `keepFromMergee` names the fields whose value comes from the other contact.Requires the API key permission `contacts.update`.
     * @param MergeContactDuplicate $body The request body
     * @param MergeRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(MergeContactDuplicate $body, ?MergeRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
