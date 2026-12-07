<?php

namespace MarketCanopy\Sdk\Client\V1\Tags;

/**
 * Requires the API key permission `tags.get`.
*/
class TagsRequestBuilderGetQueryParameters 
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
     * @var bool|null $isGlobal Filter by global vs org-scoped tags. When true, returns only global tags. When false, returns only the caller's org tags. When omitted, returns global plus caller's org tags merged.
    */
    public ?bool $isGlobal = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $search Optional search across name and slug (case-insensitive)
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
     * Instantiates a new TagsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param bool|null $isGlobal Filter by global vs org-scoped tags. When true, returns only global tags. When false, returns only the caller's org tags. When omitted, returns global plus caller's org tags merged.
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Optional search across name and slug (case-insensitive)
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public function __construct(?string $dateFrom = null, ?string $dateTo = null, ?bool $isGlobal = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null) {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->isGlobal = $isGlobal;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
    }

}
