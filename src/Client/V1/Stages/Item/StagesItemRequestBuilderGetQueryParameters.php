<?php

namespace MarketCanopy\Sdk\Client\V1\Stages\Item;

/**
 * Requires the API key permission `stages.get`.
*/
class StagesItemRequestBuilderGetQueryParameters 
{
    /**
     * @var GetModuleQueryParameterType|null $module Optional module scope. If omitted, module-specific system/org stages may be hidden (consistent with list semantics).
    */
    public ?GetModuleQueryParameterType $module = null;
    
    /**
     * @var GetStatusQueryParameterType|null $status Filter by status (default: active)
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * Instantiates a new StagesItemRequestBuilderGetQueryParameters and sets the default values.
     * @param GetModuleQueryParameterType|null $module Optional module scope. If omitted, module-specific system/org stages may be hidden (consistent with list semantics).
     * @param GetStatusQueryParameterType|null $status Filter by status (default: active)
    */
    public function __construct(?GetModuleQueryParameterType $module = null, ?GetStatusQueryParameterType $status = null) {
        $this->module = $module;
        $this->status = $status;
    }

}
