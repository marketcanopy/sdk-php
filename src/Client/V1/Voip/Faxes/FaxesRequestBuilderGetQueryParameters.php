<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Faxes;

/**
 * Requires the API key permission `voip_faxes.get`.
*/
class FaxesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var GetDirectionQueryParameterType|null $direction 
    */
    public ?GetDirectionQueryParameterType $direction = null;
    
    /**
     * @var string|null $faxAccountRef Only faxes on this box
    */
    public ?string $faxAccountRef = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $search Search by remote number, local number or remote name
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sortBy Sort field
    */
    public ?string $sortBy = null;
    
    /**
     * @var GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public ?GetSortOrderQueryParameterType $sortOrder = null;
    
    /**
     * @var GetStatusQueryParameterType|null $status 
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * Instantiates a new FaxesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param GetDirectionQueryParameterType|null $direction 
     * @param string|null $faxAccountRef Only faxes on this box
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search by remote number, local number or remote name
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
    */
    public function __construct(?string $dateFrom = null, ?string $dateTo = null, ?GetDirectionQueryParameterType $direction = null, ?string $faxAccountRef = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null) {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->direction = $direction;
        $this->faxAccountRef = $faxAccountRef;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
    }

}
