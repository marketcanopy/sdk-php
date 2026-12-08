<?php

namespace MarketCanopy\Sdk\Client\V1\Files;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class FilesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var FilesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?FilesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new FilesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param FilesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?FilesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new FilesRequestBuilderGetQueryParameters.
     * @param GetAccessQueryParameterType|null $access Filter by access level
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param array<string>|null $fileType Filter by fileType (repeatable query param)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $refId Filter by reference entity ID
     * @param array<string>|null $refs Filter by multiple reference pairs. OR semantics across refs. Use nested query objects: refs[0][refType]=Application&refs[0][refId]=...
     * @param GetRefTypeQueryParameterType|null $refType Filter by reference entity type
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status Filter by status
     * @return FilesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetAccessQueryParameterType $access = null, ?string $dateFrom = null, ?string $dateTo = null, ?array $fileType = null, ?float $limit = null, ?float $page = null, ?string $refId = null, ?array $refs = null, ?GetRefTypeQueryParameterType $refType = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null): FilesRequestBuilderGetQueryParameters {
        return new FilesRequestBuilderGetQueryParameters($access, $dateFrom, $dateTo, $fileType, $limit, $page, $refId, $refs, $refType, $search, $sortBy, $sortOrder, $status);
    }

}
