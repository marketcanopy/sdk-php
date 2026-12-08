<?php

namespace MarketCanopy\Sdk\Client\V1\Knowledge\Tags;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TagsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TagsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TagsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TagsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TagsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TagsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TagsRequestBuilderGetQueryParameters.
     * @param float|null $limit Maximum suggestions to return (1-50, default 20)
     * @param string|null $q Filter suggestions by label/slug substring (case-insensitive)
     * @return TagsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?float $limit = null, ?string $q = null): TagsRequestBuilderGetQueryParameters {
        return new TagsRequestBuilderGetQueryParameters($limit, $q);
    }

}
