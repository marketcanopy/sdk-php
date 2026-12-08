<?php

namespace MarketCanopy\Sdk\Client\V1\Reports\Usage\Export;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ExportRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ExportRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ExportRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ExportRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ExportRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ExportRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ExportRequestBuilderGetQueryParameters.
     * @param string|null $periodId Period to report on. Defaults to the newest period.
     * @return ExportRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $periodId = null): ExportRequestBuilderGetQueryParameters {
        return new ExportRequestBuilderGetQueryParameters($periodId);
    }

}
