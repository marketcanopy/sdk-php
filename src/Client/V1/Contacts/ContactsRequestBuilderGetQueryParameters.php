<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts;

/**
 * Lists contacts across the organization with pagination and search. For the contact attached to a specific lead or application, use the by-lead or by-application routes instead.
*/
class ContactsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $contactPhone Exact E.164 phone match against the contact primary phone. Distinct from `search`, which matches the number as a substring alongside name and email — a caller looking up who owns a number needs the exact one.
    */
    public ?string $contactPhone = null;
    
    /**
     * @var string|null $createdBy Filter by the user who created the contact
    */
    public ?string $createdBy = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var string|null $faxPhone Exact E.164 match against the contact fax number (ADR 0406 decision 11).
    */
    public ?string $faxPhone = null;
    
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
     * Instantiates a new ContactsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $contactPhone Exact E.164 phone match against the contact primary phone. Distinct from `search`, which matches the number as a substring alongside name and email — a caller looking up who owns a number needs the exact one.
     * @param string|null $createdBy Filter by the user who created the contact
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param string|null $faxPhone Exact E.164 match against the contact fax number (ADR 0406 decision 11).
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public function __construct(?string $contactPhone = null, ?string $createdBy = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $faxPhone = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null) {
        $this->contactPhone = $contactPhone;
        $this->createdBy = $createdBy;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->faxPhone = $faxPhone;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
    }

}
