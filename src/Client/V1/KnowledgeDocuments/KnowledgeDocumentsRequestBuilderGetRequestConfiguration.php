<?php

namespace MarketCanopy\Sdk\Client\V1\KnowledgeDocuments;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class KnowledgeDocumentsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var KnowledgeDocumentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?KnowledgeDocumentsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new KnowledgeDocumentsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param KnowledgeDocumentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?KnowledgeDocumentsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new KnowledgeDocumentsRequestBuilderGetQueryParameters.
     * @param string|null $corpusId Only documents in this library
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @param bool|null $unfiledOnly Only documents that belong to no library.
     * @return KnowledgeDocumentsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $corpusId = null, ?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null, ?bool $unfiledOnly = null): KnowledgeDocumentsRequestBuilderGetQueryParameters {
        return new KnowledgeDocumentsRequestBuilderGetQueryParameters($corpusId, $dateFrom, $dateTo, $limit, $page, $search, $sortBy, $sortOrder, $status, $unfiledOnly);
    }

}
