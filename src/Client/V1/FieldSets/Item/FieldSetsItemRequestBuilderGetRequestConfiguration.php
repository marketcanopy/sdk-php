<?php

namespace MarketCanopy\Sdk\Client\V1\FieldSets\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class FieldSetsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var FieldSetsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?FieldSetsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new FieldSetsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param FieldSetsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?FieldSetsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new FieldSetsItemRequestBuilderGetQueryParameters.
     * @param string|null $escapedInclude Comma-separated includes. Supported: fields (populates items.fieldId and groups.items.fieldId), stage (populates stage via stageId)
     * @return FieldSetsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $escapedInclude = null): FieldSetsItemRequestBuilderGetQueryParameters {
        return new FieldSetsItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
