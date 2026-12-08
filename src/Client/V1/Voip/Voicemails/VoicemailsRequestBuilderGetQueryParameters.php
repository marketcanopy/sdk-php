<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Voicemails;

/**
 * Requires the API key permission `voicemail.get`.
*/
class VoicemailsRequestBuilderGetQueryParameters 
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
     * @var bool|null $unread When true, return only unread messages
    */
    public ?bool $unread = null;
    
    /**
     * @var string|null $userRef Narrow to the voicemail of a single user (ADR 0177)
    */
    public ?string $userRef = null;
    
    /**
     * Instantiates a new VoicemailsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param bool|null $unread When true, return only unread messages
     * @param string|null $userRef Narrow to the voicemail of a single user (ADR 0177)
    */
    public function __construct(?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?bool $unread = null, ?string $userRef = null) {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->unread = $unread;
        $this->userRef = $userRef;
    }

}
