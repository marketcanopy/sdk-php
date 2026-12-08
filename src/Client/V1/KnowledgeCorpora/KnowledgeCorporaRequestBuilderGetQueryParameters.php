<?php

namespace MarketCanopy\Sdk\Client\V1\KnowledgeCorpora;

/**
 * Requires the API key permission `knowledge_libraries.get`.
*/
class KnowledgeCorporaRequestBuilderGetQueryParameters 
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
     * @var string|null $ownerProfileId Only libraries owned implicitly by this assistant profile
    */
    public ?string $ownerProfileId = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $search Search query
    */
    public ?string $search = null;
    
    /**
     * @var bool|null $sharedOnly Only shared libraries (those with no owning profile).
    */
    public ?bool $sharedOnly = null;
    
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
     * Instantiates a new KnowledgeCorporaRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param string|null $ownerProfileId Only libraries owned implicitly by this assistant profile
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param bool|null $sharedOnly Only shared libraries (those with no owning profile).
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
    */
    public function __construct(?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?string $ownerProfileId = null, ?float $page = null, ?string $search = null, ?bool $sharedOnly = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null) {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->limit = $limit;
        $this->ownerProfileId = $ownerProfileId;
        $this->page = $page;
        $this->search = $search;
        $this->sharedOnly = $sharedOnly;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
    }

}
