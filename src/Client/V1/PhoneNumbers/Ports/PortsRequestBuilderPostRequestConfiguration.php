<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PortsRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PortsRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?PortsRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PortsRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PortsRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PortsRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PortsRequestBuilderPostQueryParameters.
     * @param bool|null $draft Save as a draft without submitting (no charge, no completeness check)
     * @return PortsRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?bool $draft = null): PortsRequestBuilderPostQueryParameters {
        return new PortsRequestBuilderPostQueryParameters($draft);
    }

}
