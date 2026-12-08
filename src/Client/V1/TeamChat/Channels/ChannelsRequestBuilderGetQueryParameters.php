<?php

namespace MarketCanopy\Sdk\Client\V1\TeamChat\Channels;

/**
 * List my channels
*/
class ChannelsRequestBuilderGetQueryParameters 
{
    /**
     * @var GetTabQueryParameterType|null $tab List tab filter
    */
    public ?GetTabQueryParameterType $tab = null;
    
    /**
     * @var GetTypeQueryParameterType|null $type 
    */
    public ?GetTypeQueryParameterType $type = null;
    
    /**
     * Instantiates a new ChannelsRequestBuilderGetQueryParameters and sets the default values.
     * @param GetTabQueryParameterType|null $tab List tab filter
     * @param GetTypeQueryParameterType|null $type 
    */
    public function __construct(?GetTabQueryParameterType $tab = null, ?GetTypeQueryParameterType $type = null) {
        $this->tab = $tab;
        $this->type = $type;
    }

}
