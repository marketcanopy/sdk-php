<?php

namespace MarketCanopy\Sdk\Client\V1\AutomationRules;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AutomationRulesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AutomationRulesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AutomationRulesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AutomationRulesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AutomationRulesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AutomationRulesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AutomationRulesRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param bool|null $enabled Filter by enabled state
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param string|null $widgetId Filter to rules scoped to this ChatWidget
     * @return AutomationRulesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?bool $enabled = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $widgetId = null): AutomationRulesRequestBuilderGetQueryParameters {
        return new AutomationRulesRequestBuilderGetQueryParameters($dateFrom, $dateTo, $enabled, $limit, $page, $search, $sortBy, $sortOrder, $widgetId);
    }

}
