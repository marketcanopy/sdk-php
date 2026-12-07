<?php

namespace MarketCanopy\Sdk\Client\V1\Pipelines\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PipelinesItemRequestBuilderDeleteRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PipelinesItemRequestBuilderDeleteQueryParameters|null $queryParameters Request query parameters
    */
    public ?PipelinesItemRequestBuilderDeleteQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PipelinesItemRequestBuilderDeleteRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PipelinesItemRequestBuilderDeleteQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PipelinesItemRequestBuilderDeleteQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PipelinesItemRequestBuilderDeleteQueryParameters.
     * @param string|null $moveToPipelineId Pipeline the referenced leads move to
     * @param string|null $moveToStageId Stage of `moveToPipelineId` the referenced leads move to
     * @return PipelinesItemRequestBuilderDeleteQueryParameters
    */
    public static function createQueryParameters(?string $moveToPipelineId = null, ?string $moveToStageId = null): PipelinesItemRequestBuilderDeleteQueryParameters {
        return new PipelinesItemRequestBuilderDeleteQueryParameters($moveToPipelineId, $moveToStageId);
    }

}
