<?php

namespace MarketCanopy\Sdk\Client\V1\Tags\Entity\Item\Item;

use MarketCanopy\Sdk\Client\Models\EntityTagsPopulateParam;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WithEntityItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WithEntityItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WithEntityItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WithEntityItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WithEntityItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WithEntityItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WithEntityItemRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param array<EntityTagsPopulateParam>|null $populate Repeatable relations to populate. Supported: tag
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @return WithEntityItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?float $page = null, ?array $populate = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null): WithEntityItemRequestBuilderGetQueryParameters {
        return new WithEntityItemRequestBuilderGetQueryParameters($dateFrom, $dateTo, $limit, $page, $populate, $search, $sortBy, $sortOrder);
    }

}
