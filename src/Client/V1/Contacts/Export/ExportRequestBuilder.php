<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Export;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ContactExport;
use MarketCanopy\Sdk\Client\Models\ContactListJobEnvelope;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/contacts/export
*/
class ExportRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new ExportRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contacts/export');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Writes the selected contacts (the ids given, or what the list shows for a saved view, search and owner filter) with the chosen columns to a CSV in Files. Up to 500 contacts are ready in the response with `downloadUrl`; more are written in the background, and `GET /contacts/jobs/{jobId}` returns the download when ready. At most 100,000 rows. Every export is recorded in the audit log.Requires the API key permission `contacts.get`.
     * @param ContactExport $body The request body
     * @param ExportRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ContactListJobEnvelope|null>
     * @throws Exception
    */
    public function post(ContactExport $body, ?ExportRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ContactListJobEnvelope::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Writes the selected contacts (the ids given, or what the list shows for a saved view, search and owner filter) with the chosen columns to a CSV in Files. Up to 500 contacts are ready in the response with `downloadUrl`; more are written in the background, and `GET /contacts/jobs/{jobId}` returns the download when ready. At most 100,000 rows. Every export is recorded in the audit log.Requires the API key permission `contacts.get`.
     * @param ContactExport $body The request body
     * @param ExportRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(ContactExport $body, ?ExportRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ExportRequestBuilder
    */
    public function withUrl(string $rawUrl): ExportRequestBuilder {
        return new ExportRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
