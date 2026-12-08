<?php

namespace MarketCanopy\Sdk\Client\V1\TeamChat\Channels;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ChannelsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ChannelsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ChannelsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ChannelsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ChannelsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ChannelsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ChannelsRequestBuilderGetQueryParameters.
     * @param GetTabQueryParameterType|null $tab List tab filter
     * @param GetTypeQueryParameterType|null $type 
     * @return ChannelsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetTabQueryParameterType $tab = null, ?GetTypeQueryParameterType $type = null): ChannelsRequestBuilderGetQueryParameters {
        return new ChannelsRequestBuilderGetQueryParameters($tab, $type);
    }

}
