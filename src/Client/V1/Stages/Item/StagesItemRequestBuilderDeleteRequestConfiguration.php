<?php

namespace MarketCanopy\Sdk\Client\V1\Stages\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class StagesItemRequestBuilderDeleteRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var StagesItemRequestBuilderDeleteQueryParameters|null $queryParameters Request query parameters
    */
    public ?StagesItemRequestBuilderDeleteQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new StagesItemRequestBuilderDeleteRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param StagesItemRequestBuilderDeleteQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?StagesItemRequestBuilderDeleteQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new StagesItemRequestBuilderDeleteQueryParameters.
     * @param string|null $moveToStageId Active stage in the same pipeline that receives leads before this stage is archived.
     * @return StagesItemRequestBuilderDeleteQueryParameters
    */
    public static function createQueryParameters(?string $moveToStageId = null): StagesItemRequestBuilderDeleteQueryParameters {
        return new StagesItemRequestBuilderDeleteQueryParameters($moveToStageId);
    }

}
