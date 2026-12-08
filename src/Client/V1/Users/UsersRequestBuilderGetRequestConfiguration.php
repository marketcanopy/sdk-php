<?php

namespace MarketCanopy\Sdk\Client\V1\Users;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class UsersRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var UsersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?UsersRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new UsersRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param UsersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?UsersRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new UsersRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param bool|null $emailVerified Filter by whether the user's email is verified
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status Filter by user status
     * @return UsersRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?bool $emailVerified = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null): UsersRequestBuilderGetQueryParameters {
        return new UsersRequestBuilderGetQueryParameters($dateFrom, $dateTo, $emailVerified, $limit, $page, $search, $sortBy, $sortOrder, $status);
    }

}
