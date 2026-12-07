<?php

namespace MarketCanopy\Sdk\Client\V1\Tags;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TagsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TagsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TagsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TagsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TagsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TagsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TagsRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param bool|null $isGlobal Filter by global vs org-scoped tags. When true, returns only global tags. When false, returns only the caller's org tags. When omitted, returns global plus caller's org tags merged.
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Optional search across name and slug (case-insensitive)
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @return TagsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?bool $isGlobal = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null): TagsRequestBuilderGetQueryParameters {
        return new TagsRequestBuilderGetQueryParameters($dateFrom, $dateTo, $isGlobal, $limit, $page, $search, $sortBy, $sortOrder);
    }

}
