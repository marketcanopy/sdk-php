<?php

namespace MarketCanopy\Sdk\Client\V1\TeamChat\Channels\Item\Messages\Item\Replies;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class RepliesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var RepliesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?RepliesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new RepliesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param RepliesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?RepliesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new RepliesRequestBuilderGetQueryParameters.
     * @param float|null $limit 
     * @return RepliesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?float $limit = null): RepliesRequestBuilderGetQueryParameters {
        return new RepliesRequestBuilderGetQueryParameters($limit);
    }

}
