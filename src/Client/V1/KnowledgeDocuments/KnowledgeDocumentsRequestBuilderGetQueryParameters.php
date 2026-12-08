<?php

namespace MarketCanopy\Sdk\Client\V1\KnowledgeDocuments;

/**
 * Filter by `corpusId` for one library, or `unfiledOnly` for documents that belong to none.Requires the API key permission `knowledge_libraries.get`.
*/
class KnowledgeDocumentsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $corpusId Only documents in this library
    */
    public ?string $corpusId = null;
    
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
     * @var GetStatusQueryParameterType|null $status 
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * @var bool|null $unfiledOnly Only documents that belong to no library.
    */
    public ?bool $unfiledOnly = null;
    
    /**
     * Instantiates a new KnowledgeDocumentsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $corpusId Only documents in this library
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @param bool|null $unfiledOnly Only documents that belong to no library.
    */
    public function __construct(?string $corpusId = null, ?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null, ?bool $unfiledOnly = null) {
        $this->corpusId = $corpusId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
        $this->unfiledOnly = $unfiledOnly;
    }

}
