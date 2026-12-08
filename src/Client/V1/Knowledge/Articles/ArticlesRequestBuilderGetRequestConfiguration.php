<?php

namespace MarketCanopy\Sdk\Client\V1\Knowledge\Articles;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ArticlesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ArticlesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ArticlesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ArticlesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ArticlesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ArticlesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ArticlesRequestBuilderGetQueryParameters.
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
     * @return ArticlesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?bool $agentManaged = null, ?GetAudienceQueryParameterType $audience = null, ?string $category = null, ?string $collectionId = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $helpdeskId = null, ?bool $includeArchived = null, ?float $limit = null, ?string $locale = null, ?float $page = null, ?bool $published = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?bool $stale = null): ArticlesRequestBuilderGetQueryParameters {
        return new ArticlesRequestBuilderGetQueryParameters($agentManaged, $audience, $category, $collectionId, $dateFrom, $dateTo, $helpdeskId, $includeArchived, $limit, $locale, $page, $published, $search, $sortBy, $sortOrder, $stale);
    }

}
