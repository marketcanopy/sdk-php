<?php

namespace MarketCanopy\Sdk\Client\V1\Tasks\My\Upcoming;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class UpcomingRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var UpcomingRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?UpcomingRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new UpcomingRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param UpcomingRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?UpcomingRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new UpcomingRequestBuilderGetQueryParameters.
     * @param float|null $limit 
     * @return UpcomingRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?float $limit = null): UpcomingRequestBuilderGetQueryParameters {
        return new UpcomingRequestBuilderGetQueryParameters($limit);
    }

}
