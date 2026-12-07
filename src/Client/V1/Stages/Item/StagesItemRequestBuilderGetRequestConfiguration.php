<?php

namespace MarketCanopy\Sdk\Client\V1\Stages\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class StagesItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var StagesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?StagesItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new StagesItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param StagesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?StagesItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new StagesItemRequestBuilderGetQueryParameters.
     * @param GetModuleQueryParameterType|null $module Optional module scope. If omitted, module-specific system/org stages may be hidden (consistent with list semantics).
     * @param GetStatusQueryParameterType|null $status Filter by status (default: active)
     * @return StagesItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetModuleQueryParameterType $module = null, ?GetStatusQueryParameterType $status = null): StagesItemRequestBuilderGetQueryParameters {
        return new StagesItemRequestBuilderGetQueryParameters($module, $status);
    }

}
