<?php

namespace MarketCanopy\Sdk\Client\V1\Firewall\Rules;

use MarketCanopy\Sdk\Client\Models\FirewallChannel;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class RulesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var RulesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?RulesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new RulesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param RulesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?RulesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new RulesRequestBuilderGetQueryParameters.
     * @param FirewallChannel|null $channel Rules that block this channel, directly or through 'all' on a type enforced there; 'all' lists only rules that name 'all'
     * @param GetDirectionQueryParameterType|null $direction 
     * @param float|null $limit 
     * @param float|null $page 
     * @param string|null $search 
     * @param GetTypeQueryParameterType|null $type 
     * @return RulesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?FirewallChannel $channel = null, ?GetDirectionQueryParameterType $direction = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?GetTypeQueryParameterType $type = null): RulesRequestBuilderGetQueryParameters {
        return new RulesRequestBuilderGetQueryParameters($channel, $direction, $limit, $page, $search, $type);
    }

}
