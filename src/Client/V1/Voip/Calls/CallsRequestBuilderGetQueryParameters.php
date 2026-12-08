<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Calls;

/**
 * Requires the API key permission `calls.get`.
*/
class CallsRequestBuilderGetQueryParameters 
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
     * @var string|null $from Filter by caller number (E.164 substring).
    */
    public ?string $from = null;
    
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
     * @var string|null $startedAfter Call window start (ISO date). Matches startedAt >= value.
    */
    public ?string $startedAfter = null;
    
    /**
     * @var string|null $startedBefore Call window end (ISO date). Matches startedAt <= value.
    */
    public ?string $startedBefore = null;
    
    /**
     * @var array<GetStatusQueryParameterType> $status Filter by status (repeatable or comma-separated).
    */
    public array $status;
    
    /**
     * @var string|null $to Filter by destination number (E.164 substring).
    */
    public ?string $to = null;
    
    /**
     * Instantiates a new CallsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param GetDirectionQueryParameterType|null $direction 
     * @param string|null $from Filter by caller number (E.164 substring).
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param string|null $startedAfter Call window start (ISO date). Matches startedAt >= value.
     * @param string|null $startedBefore Call window end (ISO date). Matches startedAt <= value.
     * @param array<GetStatusQueryParameterType>|null $status Filter by status (repeatable or comma-separated).
     * @param string|null $to Filter by destination number (E.164 substring).
    */
    public function __construct(?string $dateFrom = null, ?string $dateTo = null, ?GetDirectionQueryParameterType $direction = null, ?string $from = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $startedAfter = null, ?string $startedBefore = null, ?array $status = null, ?string $to = null) {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->direction = $direction;
        $this->from = $from;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->startedAfter = $startedAfter;
        $this->startedBefore = $startedBefore;
        $this->status = $status?? [];
        $this->to = $to;
    }

}
