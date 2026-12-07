<?php

namespace MarketCanopy\Sdk\Client\V1\Tags\Entity\Item\Item;

use MarketCanopy\Sdk\Client\Models\EntityTagsPopulateParam;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WithEntityItemRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WithEntityItemRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?WithEntityItemRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WithEntityItemRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WithEntityItemRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WithEntityItemRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WithEntityItemRequestBuilderPostQueryParameters.
     * @param array<EntityTagsPopulateParam>|null $populate Repeatable relations to populate. Supported: tag
     * @return WithEntityItemRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?array $populate = null): WithEntityItemRequestBuilderPostQueryParameters {
        return new WithEntityItemRequestBuilderPostQueryParameters($populate);
    }

}
