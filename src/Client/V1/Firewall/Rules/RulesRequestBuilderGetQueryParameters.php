<?php

namespace MarketCanopy\Sdk\Client\V1\Firewall\Rules;

use MarketCanopy\Sdk\Client\Models\FirewallChannel;

/**
 * Requires the API key permission `firewall_rules.get`.
*/
class RulesRequestBuilderGetQueryParameters 
{
    /**
     * @var FirewallChannel|null $channel Rules that block this channel, directly or through 'all' on a type enforced there; 'all' lists only rules that name 'all'
    */
    public ?FirewallChannel $channel = null;
    
    /**
     * @var GetDirectionQueryParameterType|null $direction 
    */
    public ?GetDirectionQueryParameterType $direction = null;
    
    /**
     * @var float|null $limit 
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $page 
    */
    public ?float $page = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var GetTypeQueryParameterType|null $type 
    */
    public ?GetTypeQueryParameterType $type = null;
    
    /**
     * Instantiates a new RulesRequestBuilderGetQueryParameters and sets the default values.
     * @param FirewallChannel|null $channel Rules that block this channel, directly or through 'all' on a type enforced there; 'all' lists only rules that name 'all'
     * @param GetDirectionQueryParameterType|null $direction 
     * @param float|null $limit 
     * @param float|null $page 
     * @param string|null $search 
     * @param GetTypeQueryParameterType|null $type 
    */
    public function __construct(?FirewallChannel $channel = null, ?GetDirectionQueryParameterType $direction = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?GetTypeQueryParameterType $type = null) {
        $this->channel = $channel;
        $this->direction = $direction;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->type = $type;
    }

}
