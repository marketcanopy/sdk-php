<?php

namespace MarketCanopy\Sdk\Client\V1\Policies\Item\SendDocument;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\SendPolicyDocument;
use MarketCanopy\Sdk\Client\Models\SendPolicyDocumentResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/policies/{id}/send-document
*/
class SendDocumentRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new SendDocumentRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/policies/{id}/send-document');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Emails the customer the selected policy document(s) using the product delivery profile (attach vs. mailed + download link) and product-specific instructions. The selected file ids are validated against this policy and recorded on the EmailLog.Requires the API key permission `policies.patch`.
     * @param SendPolicyDocument $body The request body
     * @param SendDocumentRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<SendPolicyDocumentResponse|null>
     * @throws Exception
    */
    public function post(SendPolicyDocument $body, ?SendDocumentRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [SendPolicyDocumentResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Emails the customer the selected policy document(s) using the product delivery profile (attach vs. mailed + download link) and product-specific instructions. The selected file ids are validated against this policy and recorded on the EmailLog.Requires the API key permission `policies.patch`.
     * @param SendPolicyDocument $body The request body
     * @param SendDocumentRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(SendPolicyDocument $body, ?SendDocumentRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return SendDocumentRequestBuilder
    */
    public function withUrl(string $rawUrl): SendDocumentRequestBuilder {
        return new SendDocumentRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
