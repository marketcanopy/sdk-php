<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PortsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PortsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PortsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PortsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PortsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PortsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PortsRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param string|null $organizationId Reviewers only: one organization’s ports
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param GetSortByQueryParameterType|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @return PortsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?string $organizationId = null, ?float $page = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null): PortsRequestBuilderGetQueryParameters {
        return new PortsRequestBuilderGetQueryParameters($dateFrom, $dateTo, $limit, $organizationId, $page, $search, $sortBy, $sortOrder, $status);
    }

}
