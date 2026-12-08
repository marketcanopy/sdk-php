<?php

namespace MarketCanopy\Sdk\Client\V1\KnowledgeDocuments;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\CreateKnowledgeDocument;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\KnowledgeDocumentGetResponse;
use MarketCanopy\Sdk\Client\Models\KnowledgeDocumentsListResponse;
use MarketCanopy\Sdk\Client\V1\KnowledgeDocuments\Item\KnowledgeDocumentsItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/knowledge-documents
*/
class KnowledgeDocumentsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.knowledgeDocuments.item collection
     * @param string $id Knowledge document id
     * @return KnowledgeDocumentsItemRequestBuilder
    */
    public function byId(string $id): KnowledgeDocumentsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new KnowledgeDocumentsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new KnowledgeDocumentsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/knowledge-documents{?corpusId*,dateFrom*,dateTo*,limit*,page*,search*,sortBy*,sortOrder*,status*,unfiledOnly*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Filter by `corpusId` for one library, or `unfiledOnly` for documents that belong to none.Requires the API key permission `knowledge_libraries.get`.
     * @param KnowledgeDocumentsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<KnowledgeDocumentsListResponse|null>
     * @throws Exception
    */
    public function get(?KnowledgeDocumentsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [KnowledgeDocumentsListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Creates the row in `pending`. For an upload, this must happen before the file upload so `refId` has a target.Requires the API key permission `knowledge_libraries.create`.
     * @param CreateKnowledgeDocument $body The request body
     * @param KnowledgeDocumentsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<KnowledgeDocumentGetResponse|null>
     * @throws Exception
    */
    public function post(CreateKnowledgeDocument $body, ?KnowledgeDocumentsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [KnowledgeDocumentGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Filter by `corpusId` for one library, or `unfiledOnly` for documents that belong to none.Requires the API key permission `knowledge_libraries.get`.
     * @param KnowledgeDocumentsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?KnowledgeDocumentsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Creates the row in `pending`. For an upload, this must happen before the file upload so `refId` has a target.Requires the API key permission `knowledge_libraries.create`.
     * @param CreateKnowledgeDocument $body The request body
     * @param KnowledgeDocumentsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CreateKnowledgeDocument $body, ?KnowledgeDocumentsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return KnowledgeDocumentsRequestBuilder
    */
    public function withUrl(string $rawUrl): KnowledgeDocumentsRequestBuilder {
        return new KnowledgeDocumentsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
