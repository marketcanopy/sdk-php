<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Campaigns;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\CreateTenDlcCampaign;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\TenDlcCampaignGetResponse;
use MarketCanopy\Sdk\Client\Models\TenDlcCampaignsListResponse;
use MarketCanopy\Sdk\Client\V1\OneZerodlc\Campaigns\Item\CampaignsItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/10dlc/campaigns
*/
class CampaignsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.OneZerodlc.campaigns.item collection
     * @param string $id Unique identifier of the item
     * @return CampaignsItemRequestBuilder
    */
    public function byId(string $id): CampaignsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new CampaignsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new CampaignsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/10dlc/campaigns{?brandId*,dateFrom*,dateTo*,draft*,limit*,organizationId*,page*,search*,sortBy*,sortOrder*,status*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * List 10DLC campaigns (the active organization; every organization for reviewers)
     * @param CampaignsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<TenDlcCampaignsListResponse|null>
     * @throws Exception
    */
    public function get(?CampaignsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [TenDlcCampaignsListResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Create a campaign on a registered brand and submit it (charges the vetting fee and first month to `payment`), or save a draft
     * @param CreateTenDlcCampaign $body The request body
     * @param CampaignsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<TenDlcCampaignGetResponse|null>
     * @throws Exception
    */
    public function post(CreateTenDlcCampaign $body, ?CampaignsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '403' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '409' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
                '422' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [TenDlcCampaignGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * List 10DLC campaigns (the active organization; every organization for reviewers)
     * @param CampaignsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?CampaignsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Create a campaign on a registered brand and submit it (charges the vetting fee and first month to `payment`), or save a draft
     * @param CreateTenDlcCampaign $body The request body
     * @param CampaignsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CreateTenDlcCampaign $body, ?CampaignsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return CampaignsRequestBuilder
    */
    public function withUrl(string $rawUrl): CampaignsRequestBuilder {
        return new CampaignsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
