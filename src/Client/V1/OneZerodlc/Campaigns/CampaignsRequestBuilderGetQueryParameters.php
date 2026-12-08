<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Campaigns;

/**
 * List 10DLC campaigns (the active organization; every organization for reviewers)
*/
class CampaignsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $brandId Limit to one brand
    */
    public ?string $brandId = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var string|null $organizationId Reviewers only: limit to one organization. Ignored for everyone else.
    */
    public ?string $organizationId = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $search Search query
    */
    public ?string $search = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy Sort field
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public ?GetSortOrderQueryParameterType $sortOrder = null;
    
    /**
     * @var GetStatusQueryParameterType|null $status 
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * Instantiates a new CampaignsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $brandId = null, ?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?string $organizationId = null, ?float $page = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null) {
        $this->brandId = $brandId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->limit = $limit;
        $this->organizationId = $organizationId;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
    }

}
