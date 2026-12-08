<?php

namespace MarketCanopy\Sdk\Client\V1\AutomationRules;

/**
 * Requires the API key permission `automation_rules.get`.
*/
class AutomationRulesRequestBuilderGetQueryParameters 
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
     * @var bool|null $enabled Filter by enabled state
    */
    public ?bool $enabled = null;
    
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
     * @var string|null $widgetId Filter to rules scoped to this ChatWidget
    */
    public ?string $widgetId = null;
    
    /**
     * Instantiates a new AutomationRulesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param bool|null $enabled Filter by enabled state
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param string|null $widgetId Filter to rules scoped to this ChatWidget
    */
    public function __construct(?string $dateFrom = null, ?string $dateTo = null, ?bool $enabled = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $widgetId = null) {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->enabled = $enabled;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->widgetId = $widgetId;
    }

}
