<?php

namespace MarketCanopy\Sdk\Client\V1\Invoices;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class InvoicesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var InvoicesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?InvoicesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new InvoicesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param InvoicesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?InvoicesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new InvoicesRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $refId Filter by attached entity id
     * @param GetRefTypeQueryParameterType|null $refType Filter by attached entity type
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status Filter by status
     * @return InvoicesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?float $page = null, ?string $refId = null, ?GetRefTypeQueryParameterType $refType = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null): InvoicesRequestBuilderGetQueryParameters {
        return new InvoicesRequestBuilderGetQueryParameters($dateFrom, $dateTo, $limit, $page, $refId, $refType, $search, $sortBy, $sortOrder, $status);
    }

}
