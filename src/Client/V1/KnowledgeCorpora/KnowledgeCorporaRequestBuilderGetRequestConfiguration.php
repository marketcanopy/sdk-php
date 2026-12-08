<?php

namespace MarketCanopy\Sdk\Client\V1\KnowledgeCorpora;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class KnowledgeCorporaRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var KnowledgeCorporaRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?KnowledgeCorporaRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new KnowledgeCorporaRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param KnowledgeCorporaRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?KnowledgeCorporaRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new KnowledgeCorporaRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param string|null $ownerProfileId Only libraries owned implicitly by this assistant profile
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param bool|null $sharedOnly Only shared libraries (those with no owning profile).
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @return KnowledgeCorporaRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?string $ownerProfileId = null, ?float $page = null, ?string $search = null, ?bool $sharedOnly = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null): KnowledgeCorporaRequestBuilderGetQueryParameters {
        return new KnowledgeCorporaRequestBuilderGetQueryParameters($dateFrom, $dateTo, $limit, $ownerProfileId, $page, $search, $sharedOnly, $sortBy, $sortOrder, $status);
    }

}
