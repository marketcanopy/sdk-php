<?php

namespace MarketCanopy\Sdk\Client\V1\Pipelines\Item;

/**
 * Refused while leads reference it unless `moveToPipelineId` and `moveToStageId` are supplied. The move, the delete and the capacity release commit together.Requires the API key permission `stages.delete`.
*/
class PipelinesItemRequestBuilderDeleteQueryParameters 
{
    /**
     * @var string|null $moveToPipelineId Pipeline the referenced leads move to
    */
    public ?string $moveToPipelineId = null;
    
    /**
     * @var string|null $moveToStageId Stage of `moveToPipelineId` the referenced leads move to
    */
    public ?string $moveToStageId = null;
    
    /**
     * Instantiates a new PipelinesItemRequestBuilderDeleteQueryParameters and sets the default values.
     * @param string|null $moveToPipelineId Pipeline the referenced leads move to
     * @param string|null $moveToStageId Stage of `moveToPipelineId` the referenced leads move to
    */
    public function __construct(?string $moveToPipelineId = null, ?string $moveToStageId = null) {
        $this->moveToPipelineId = $moveToPipelineId;
        $this->moveToStageId = $moveToStageId;
    }

}
