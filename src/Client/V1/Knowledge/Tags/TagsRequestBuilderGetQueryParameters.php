<?php

namespace MarketCanopy\Sdk\Client\V1\Knowledge\Tags;

/**
 * Requires the API key permission `knowledge.get`.
*/
class TagsRequestBuilderGetQueryParameters 
{
    /**
     * @var float|null $limit Maximum suggestions to return (1-50, default 20)
    */
    public ?float $limit = null;
    
    /**
     * @var string|null $q Filter suggestions by label/slug substring (case-insensitive)
    */
    public ?string $q = null;
    
    /**
     * Instantiates a new TagsRequestBuilderGetQueryParameters and sets the default values.
     * @param float|null $limit Maximum suggestions to return (1-50, default 20)
     * @param string|null $q Filter suggestions by label/slug substring (case-insensitive)
    */
    public function __construct(?float $limit = null, ?string $q = null) {
        $this->limit = $limit;
        $this->q = $q;
    }

}
