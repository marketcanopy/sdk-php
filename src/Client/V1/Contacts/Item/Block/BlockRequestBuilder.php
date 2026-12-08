<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Item\Block;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\BlockContactDto;
use MarketCanopy\Sdk\Client\Models\ContactResponse;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/contacts/{id}/block
*/
class BlockRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new BlockRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contacts/{id}/block');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Blocks the person, not a snapshot of their identifiers: the rule holds the contact id, so it keeps matching after they change their email or phone. Inbound messages from them are dropped silently (no conversation, no ticket, no notification, and they are not told), and outbound sends to them are refused with 403 RECIPIENT_BLOCKED. Idempotent.Requires the API key permission `contacts.update`.
     * @param BlockContactDto $body The request body
     * @param BlockRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ContactResponse|null>
     * @throws Exception
    */
    public function post(BlockContactDto $body, ?BlockRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ContactResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Blocks the person, not a snapshot of their identifiers: the rule holds the contact id, so it keeps matching after they change their email or phone. Inbound messages from them are dropped silently (no conversation, no ticket, no notification, and they are not told), and outbound sends to them are refused with 403 RECIPIENT_BLOCKED. Idempotent.Requires the API key permission `contacts.update`.
     * @param BlockContactDto $body The request body
     * @param BlockRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(BlockContactDto $body, ?BlockRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return BlockRequestBuilder
    */
    public function withUrl(string $rawUrl): BlockRequestBuilder {
        return new BlockRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
