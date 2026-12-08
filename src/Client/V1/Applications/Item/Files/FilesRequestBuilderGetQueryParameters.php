<?php

namespace MarketCanopy\Sdk\Client\V1\Applications\Item\Files;

/**
 * Lists files uploaded within this application's scope. Returns file metadata; download URLs are issued by the files routes.Requires the API key permission `applications.get`.
*/
class FilesRequestBuilderGetQueryParameters 
{
    /**
     * @var GetAccessQueryParameterType|null $access Filter by access level
    */
    public ?GetAccessQueryParameterType $access = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var array<string>|null $fileType Filter by fileType (repeatable query param)
    */
    public ?array $fileType = null;
    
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
     * Instantiates a new FilesRequestBuilderGetQueryParameters and sets the default values.
     * @param GetAccessQueryParameterType|null $access Filter by access level
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param array<string>|null $fileType Filter by fileType (repeatable query param)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public function __construct(?GetAccessQueryParameterType $access = null, ?string $dateFrom = null, ?string $dateTo = null, ?array $fileType = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null) {
        $this->access = $access;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->fileType = $fileType;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
    }

}
