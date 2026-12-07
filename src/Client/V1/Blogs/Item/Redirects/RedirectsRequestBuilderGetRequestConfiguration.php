<?php

namespace MarketCanopy\Sdk\Client\V1\Blogs\Item\Redirects;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class RedirectsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var RedirectsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?RedirectsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new RedirectsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param RedirectsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?RedirectsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new RedirectsRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @return RedirectsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null): RedirectsRequestBuilderGetQueryParameters {
        return new RedirectsRequestBuilderGetQueryParameters($dateFrom, $dateTo, $limit, $page, $search, $sortBy, $sortOrder);
    }

}
