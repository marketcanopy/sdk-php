<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Campaigns;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CampaignsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CampaignsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CampaignsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CampaignsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CampaignsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CampaignsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CampaignsRequestBuilderGetQueryParameters.
     * @param string|null $brandId Limit to one brand
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param string|null $organizationId Reviewers only: limit to one organization. Ignored for everyone else.
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param GetSortByQueryParameterType|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @return CampaignsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $brandId = null, ?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?string $organizationId = null, ?float $page = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null): CampaignsRequestBuilderGetQueryParameters {
        return new CampaignsRequestBuilderGetQueryParameters($brandId, $dateFrom, $dateTo, $limit, $organizationId, $page, $search, $sortBy, $sortOrder, $status);
    }

}
