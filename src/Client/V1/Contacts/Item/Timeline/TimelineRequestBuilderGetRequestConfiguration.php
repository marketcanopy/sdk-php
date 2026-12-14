<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Item\Timeline;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TimelineRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TimelineRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TimelineRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TimelineRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TimelineRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TimelineRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TimelineRequestBuilderGetQueryParameters.
     * @param DateTime|null $before Items strictly older than this time: the previous page’s `nextBefore`.
     * @param GetDirectionQueryParameterType|null $direction 
     * @param float|null $limit 
     * @return TimelineRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?DateTime $before = null, ?GetDirectionQueryParameterType $direction = null, ?float $limit = null): TimelineRequestBuilderGetQueryParameters {
        return new TimelineRequestBuilderGetQueryParameters($before, $direction, $limit);
    }

}
