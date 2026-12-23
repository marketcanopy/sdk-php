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
     * @var string|null $filterId Saved contact view to apply (ADR 0694 decision 3): a saved view id of refType `contact`
    */
    public ?string $filterId = null;
    
    /**
     * @var bool|null $hotLeads The Hot leads list (ADR 0736): only contacts scored hot, highest score first. Customers are left out unless the scoring settings include them.
    */
    public ?bool $hotLeads = null;
    
    /**
     * @var string|null $ids Only these contacts, as a comma-separated list of up to 100 ids: the scores of the people on a page of leads, applications or conversations
    */
    public ?string $ids = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var string|null $ownerUserId Owner filter (ADR 0694 decision 1): a member id, `me` for the caller, or `none` for contacts with no owner
    */
    public ?string $ownerUserId = null;
    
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
     * @param string|null $filterId Saved contact view to apply (ADR 0694 decision 3): a saved view id of refType `contact`
     * @param bool|null $hotLeads The Hot leads list (ADR 0736): only contacts scored hot, highest score first. Customers are left out unless the scoring settings include them.
     * @param string|null $ids Only these contacts, as a comma-separated list of up to 100 ids: the scores of the people on a page of leads, applications or conversations
     * @param float|null $limit Items per page
     * @param string|null $ownerUserId Owner filter (ADR 0694 decision 1): a member id, `me` for the caller, or `none` for contacts with no owner
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public function __construct(?string $contactPhone = null, ?string $createdBy = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $faxPhone = null, ?string $filterId = null, ?bool $hotLeads = null, ?string $ids = null, ?float $limit = null, ?string $ownerUserId = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null) {
        $this->contactPhone = $contactPhone;
        $this->createdBy = $createdBy;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->faxPhone = $faxPhone;
        $this->filterId = $filterId;
        $this->hotLeads = $hotLeads;
        $this->ids = $ids;
        $this->limit = $limit;
        $this->ownerUserId = $ownerUserId;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
    }

}
