<?php

namespace MarketCanopy\Sdk\Client\V1\Files;

/**
 * Returns paginated list of files for the organization.Requires the API key permission `files.get`.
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
     * @var string|null $refId Filter by reference entity ID
    */
    public ?string $refId = null;
    
    /**
     * @var array<string>|null $refs Filter by multiple reference pairs. OR semantics across refs. Use nested query objects: refs[0][refType]=Application&refs[0][refId]=...
    */
    public ?array $refs = null;
    
    /**
     * @var GetRefTypeQueryParameterType|null $refType Filter by reference entity type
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
     * Instantiates a new FilesRequestBuilderGetQueryParameters and sets the default values.
     * @param GetAccessQueryParameterType|null $access Filter by access level
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param array<string>|null $fileType Filter by fileType (repeatable query param)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $refId Filter by reference entity ID
     * @param array<string>|null $refs Filter by multiple reference pairs. OR semantics across refs. Use nested query objects: refs[0][refType]=Application&refs[0][refId]=...
     * @param GetRefTypeQueryParameterType|null $refType Filter by reference entity type
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status Filter by status
    */
    public function __construct(?GetAccessQueryParameterType $access = null, ?string $dateFrom = null, ?string $dateTo = null, ?array $fileType = null, ?float $limit = null, ?float $page = null, ?string $refId = null, ?array $refs = null, ?GetRefTypeQueryParameterType $refType = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null) {
        $this->access = $access;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->fileType = $fileType;
        $this->limit = $limit;
        $this->page = $page;
        $this->refId = $refId;
        $this->refs = $refs;
        $this->refType = $refType;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
    }

}
