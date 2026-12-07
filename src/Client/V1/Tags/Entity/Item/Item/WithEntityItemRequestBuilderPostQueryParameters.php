<?php

namespace MarketCanopy\Sdk\Client\V1\Tags\Entity\Item\Item;

use MarketCanopy\Sdk\Client\Models\EntityTagsPopulateParam;

/**
 * Requires the API key permission `tags.create`.
*/
class WithEntityItemRequestBuilderPostQueryParameters 
{
    /**
     * @var array<EntityTagsPopulateParam> $populate Repeatable relations to populate. Supported: tag
    */
    public array $populate;
    
    /**
     * Instantiates a new WithEntityItemRequestBuilderPostQueryParameters and sets the default values.
     * @param array<EntityTagsPopulateParam>|null $populate Repeatable relations to populate. Supported: tag
    */
    public function __construct(?array $populate = null) {
        $this->populate = $populate?? [];
    }

}
