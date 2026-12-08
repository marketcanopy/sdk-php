<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Brands\Search;

/**
 * Search registered brands for the campaign picker
*/
class SearchRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $limit 
    */
    public ?string $limit = null;
    
    /**
     * @var string|null $q Name or id
    */
    public ?string $q = null;
    
    /**
     * Instantiates a new SearchRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $limit 
     * @param string|null $q Name or id
    */
    public function __construct(?string $limit = null, ?string $q = null) {
        $this->limit = $limit;
        $this->q = $q;
    }

}
