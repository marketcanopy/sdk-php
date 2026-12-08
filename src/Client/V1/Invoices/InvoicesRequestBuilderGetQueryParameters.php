<?php

namespace MarketCanopy\Sdk\Client\V1\Invoices;

/**
 * Requires the API key permission `invoices.get`.
*/
class InvoicesRequestBuilderGetQueryParameters 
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
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $refId Filter by attached entity id
    */
    public ?string $refId = null;
    
    /**
     * @var GetRefTypeQueryParameterType|null $refType Filter by attached entity type
    */
    public ?GetRefTypeQueryParameterType $refType = null;
    
    /**
     * @var string|null $search Search query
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
     * @var GetStatusQueryParameterType|null $status Filter by status
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * Instantiates a new InvoicesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $refId Filter by attached entity id
     * @param GetRefTypeQueryParameterType|null $refType Filter by attached entity type
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status Filter by status
    */
    public function __construct(?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?float $page = null, ?string $refId = null, ?GetRefTypeQueryParameterType $refType = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null) {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->limit = $limit;
        $this->page = $page;
        $this->refId = $refId;
        $this->refType = $refType;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
    }

}
