<?php

namespace MarketCanopy\Sdk\Client\V1\Knowledge\Articles;

/**
 * Requires the API key permission `knowledge.get`.
*/
class ArticlesRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $agentManaged Filter by agent management (ADR 0562)
    */
    public ?bool $agentManaged = null;
    
    /**
     * @var GetAudienceQueryParameterType|null $audience Filter by audience (ADR 0562)
    */
    public ?GetAudienceQueryParameterType $audience = null;
    
    /**
     * @var string|null $category Filter by category label
    */
    public ?string $category = null;
    
    /**
     * @var string|null $collectionId Filter to a single collection (ref: KnowledgeCollection)
    */
    public ?string $collectionId = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var string|null $helpdeskId Filter to a single helpdesk (ref: Helpdesk)
    */
    public ?string $helpdeskId = null;
    
    /**
     * @var bool|null $includeArchived Include archived articles (default false)
    */
    public ?bool $includeArchived = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var string|null $locale Filter by locale code
    */
    public ?string $locale = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var bool|null $published Filter by published flag
    */
    public ?bool $published = null;
    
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
     * @var bool|null $stale true: only articles the verification sweep marked stale; false: only fresh ones
    */
    public ?bool $stale = null;
    
    /**
     * Instantiates a new ArticlesRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $agentManaged Filter by agent management (ADR 0562)
     * @param GetAudienceQueryParameterType|null $audience Filter by audience (ADR 0562)
     * @param string|null $category Filter by category label
     * @param string|null $collectionId Filter to a single collection (ref: KnowledgeCollection)
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param string|null $helpdeskId Filter to a single helpdesk (ref: Helpdesk)
     * @param bool|null $includeArchived Include archived articles (default false)
     * @param float|null $limit Items per page
     * @param string|null $locale Filter by locale code
     * @param float|null $page Page number (1-indexed)
     * @param bool|null $published Filter by published flag
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param bool|null $stale true: only articles the verification sweep marked stale; false: only fresh ones
    */
    public function __construct(?bool $agentManaged = null, ?GetAudienceQueryParameterType $audience = null, ?string $category = null, ?string $collectionId = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $helpdeskId = null, ?bool $includeArchived = null, ?float $limit = null, ?string $locale = null, ?float $page = null, ?bool $published = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?bool $stale = null) {
        $this->agentManaged = $agentManaged;
        $this->audience = $audience;
        $this->category = $category;
        $this->collectionId = $collectionId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->helpdeskId = $helpdeskId;
        $this->includeArchived = $includeArchived;
        $this->limit = $limit;
        $this->locale = $locale;
        $this->page = $page;
        $this->published = $published;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->stale = $stale;
    }

}
