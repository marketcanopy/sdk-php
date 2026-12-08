<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Faxes;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class FaxesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var FaxesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?FaxesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new FaxesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param FaxesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?FaxesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new FaxesRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param GetDirectionQueryParameterType|null $direction 
     * @param string|null $faxAccountRef Only faxes on this box
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search by remote number, local number or remote name
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @return FaxesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?GetDirectionQueryParameterType $direction = null, ?string $faxAccountRef = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null): FaxesRequestBuilderGetQueryParameters {
        return new FaxesRequestBuilderGetQueryParameters($dateFrom, $dateTo, $direction, $faxAccountRef, $limit, $page, $search, $sortBy, $sortOrder, $status);
    }

}
