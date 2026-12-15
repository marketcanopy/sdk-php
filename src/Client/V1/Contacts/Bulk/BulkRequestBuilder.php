<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Bulk;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ContactBulkAction;
use MarketCanopy\Sdk\Client\Models\ContactListJobEnvelope;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/contacts/bulk
*/
class BulkRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new BulkRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contacts/bulk');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Adds tags, removes tags, assigns an owner, deletes, sets an email subscription, or enrolls in a contact-triggered workflow (once per contact; needs `workflows.execute`) the selected contacts: the ids given, or every contact the list shows for a saved view, search and owner filter. Up to 500 contacts run now; more run in the background, and `GET /contacts/jobs/{jobId}` reports progress. Deleting needs `contacts.delete`, the rest `contacts.update`; without it, only contacts you created are changed. `set_email_subscription` also needs `email_preferences.patch`, and subscribing needs `consentSource` with `consentAttested: true`.
     * @param ContactBulkAction $body The request body
     * @param BulkRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ContactListJobEnvelope|null>
     * @throws Exception
    */
    public function post(ContactBulkAction $body, ?BulkRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ContactListJobEnvelope::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Adds tags, removes tags, assigns an owner, deletes, sets an email subscription, or enrolls in a contact-triggered workflow (once per contact; needs `workflows.execute`) the selected contacts: the ids given, or every contact the list shows for a saved view, search and owner filter. Up to 500 contacts run now; more run in the background, and `GET /contacts/jobs/{jobId}` reports progress. Deleting needs `contacts.delete`, the rest `contacts.update`; without it, only contacts you created are changed. `set_email_subscription` also needs `email_preferences.patch`, and subscribing needs `consentSource` with `consentAttested: true`.
     * @param ContactBulkAction $body The request body
     * @param BulkRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(ContactBulkAction $body, ?BulkRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return BulkRequestBuilder
    */
    public function withUrl(string $rawUrl): BulkRequestBuilder {
        return new BulkRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
