<?php

namespace MarketCanopy\Sdk\Client\V1\Invoices\Item;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\InvoiceGetResponse;
use MarketCanopy\Sdk\Client\Models\UpdateInvoice;
use MarketCanopy\Sdk\Client\V1\Invoices\Item\Finalize\FinalizeRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Invoices\Item\LineItems\LineItemsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Invoices\Item\PayLink\PayLinkRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Invoices\Item\Pdf\PdfRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Invoices\Item\RecordPayment\RecordPaymentRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Invoices\Item\Send\SendRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Invoices\Item\SendReceipt\SendReceiptRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Invoices\Item\Tracking\TrackingRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Invoices\Item\Void\VoidRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/invoices/{id}
*/
class InvoicesItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The finalize property
    */
    public function finalize(): FinalizeRequestBuilder {
        return new FinalizeRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The lineItems property
    */
    public function lineItems(): LineItemsRequestBuilder {
        return new LineItemsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The payLink property
    */
    public function payLink(): PayLinkRequestBuilder {
        return new PayLinkRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pdf property
    */
    public function pdf(): PdfRequestBuilder {
        return new PdfRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The recordPayment property
    */
    public function recordPayment(): RecordPaymentRequestBuilder {
        return new RecordPaymentRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The send property
    */
    public function send(): SendRequestBuilder {
        return new SendRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendReceipt property
    */
    public function sendReceipt(): SendReceiptRequestBuilder {
        return new SendReceiptRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tracking property
    */
    public function tracking(): TrackingRequestBuilder {
        return new TrackingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The void property
    */
    public function void(): VoidRequestBuilder {
        return new VoidRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new InvoicesItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/invoices/{id}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Requires the API key permission `invoices.delete`.
     * @param InvoicesItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<void|null>
     * @throws Exception
    */
    public function delete(?InvoicesItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toDeleteRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendNoContentAsync($requestInfo, $errorMappings);
    }

    /**
     * Requires the API key permission `invoices.get`.
     * @param InvoicesItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<InvoiceGetResponse|null>
     * @throws Exception
    */
    public function get(?InvoicesItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [InvoiceGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Requires the API key permission `invoices.patch`.
     * @param UpdateInvoice $body The request body
     * @param InvoicesItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<InvoiceGetResponse|null>
     * @throws Exception
    */
    public function patch(UpdateInvoice $body, ?InvoicesItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPatchRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '404' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [InvoiceGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Requires the API key permission `invoices.delete`.
     * @param InvoicesItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toDeleteRequestInformation(?InvoicesItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::DELETE;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Requires the API key permission `invoices.get`.
     * @param InvoicesItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?InvoicesItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Requires the API key permission `invoices.patch`.
     * @param UpdateInvoice $body The request body
     * @param InvoicesItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(UpdateInvoice $body, ?InvoicesItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::PATCH;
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
     * @return InvoicesItemRequestBuilder
    */
    public function withUrl(string $rawUrl): InvoicesItemRequestBuilder {
        return new InvoicesItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
