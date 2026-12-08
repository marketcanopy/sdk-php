<?php

namespace MarketCanopy\Sdk\Client\V1\Applications;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ApplicationGetResponse;
use MarketCanopy\Sdk\Client\Models\ApplicationsListResponse;
use MarketCanopy\Sdk\Client\Models\CreateApplication;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\V1\Applications\FromContact\FromContactRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Applications\FromLead\FromLeadRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Applications\Item\ApplicationsItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/applications
*/
class ApplicationsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The fromContact property
    */
    public function fromContact(): FromContactRequestBuilder {
        return new FromContactRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The fromLead property
    */
    public function fromLead(): FromLeadRequestBuilder {
        return new FromLeadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.applications.item collection
     * @param string $id Application ID
     * @return ApplicationsItemRequestBuilder
    */
    public function byId(string $id): ApplicationsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new ApplicationsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ApplicationsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/applications{?assignedUserId*,contactId*,contactPhone*,customerOrganizationId*,dateFrom*,dateTo*,fieldSetId*,filterId*,leadId*,limit*,page*,populate*,productId*,search*,sortBy*,sortOrder*,stageId*,state*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists applications with filtering, sort and pagination. Returns summaries; use the by-id route for the full record including answers.Requires the API key permission `applications.get`.
     * @param ApplicationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ApplicationsListResponse|null>
     * @throws Exception
    */
    public function get(?ApplicationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ApplicationsListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Creates an application from scratch. To carry over an existing lead's details, use the create-from-lead route instead.Requires the API key permission `applications.create`.
     * @param CreateApplication $body The request body
     * @param ApplicationsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ApplicationGetResponse|null>
     * @throws Exception
    */
    public function post(CreateApplication $body, ?ApplicationsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ApplicationGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists applications with filtering, sort and pagination. Returns summaries; use the by-id route for the full record including answers.Requires the API key permission `applications.get`.
     * @param ApplicationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ApplicationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Creates an application from scratch. To carry over an existing lead's details, use the create-from-lead route instead.Requires the API key permission `applications.create`.
     * @param CreateApplication $body The request body
     * @param ApplicationsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CreateApplication $body, ?ApplicationsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ApplicationsRequestBuilder
    */
    public function withUrl(string $rawUrl): ApplicationsRequestBuilder {
        return new ApplicationsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
