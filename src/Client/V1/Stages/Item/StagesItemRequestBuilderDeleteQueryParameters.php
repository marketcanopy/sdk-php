<?php

namespace MarketCanopy\Sdk\Client\V1\Stages\Item;

/**
 * Requires the API key permission `stages.delete`.
*/
class StagesItemRequestBuilderDeleteQueryParameters 
{
    /**
     * @var string|null $moveToStageId Active stage in the same pipeline that receives leads before this stage is archived.
    */
    public ?string $moveToStageId = null;
    
    /**
     * Instantiates a new StagesItemRequestBuilderDeleteQueryParameters and sets the default values.
     * @param string|null $moveToStageId Active stage in the same pipeline that receives leads before this stage is archived.
    */
    public function __construct(?string $moveToStageId = null) {
        $this->moveToStageId = $moveToStageId;
    }

}
