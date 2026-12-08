<?php

namespace MarketCanopy\Sdk\Client\V1\FieldSets\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Requires the API key permission `field_sets.get`.
*/
class FieldSetsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var string|null $escapedInclude Comma-separated includes. Supported: fields (populates items.fieldId and groups.items.fieldId), stage (populates stage via stageId)
    */
    public ?string $escapedInclude = null;
    
    /**
     * Instantiates a new FieldSetsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $escapedInclude Comma-separated includes. Supported: fields (populates items.fieldId and groups.items.fieldId), stage (populates stage via stageId)
    */
    public function __construct(?string $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude;
    }

}
