<?php

namespace MarketCanopy\Sdk\Client\V1\Webhooks;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WebhooksRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WebhooksRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WebhooksRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WebhooksRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WebhooksRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WebhooksRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WebhooksRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param bool|null $enabled Filter by enabled state
     * @param string|null $event Filter by event slug (must be contained in webhook events)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @return WebhooksRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?bool $enabled = null, ?string $event = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null): WebhooksRequestBuilderGetQueryParameters {
        return new WebhooksRequestBuilderGetQueryParameters($dateFrom, $dateTo, $enabled, $event, $limit, $page, $search, $sortBy, $sortOrder);
    }

}
