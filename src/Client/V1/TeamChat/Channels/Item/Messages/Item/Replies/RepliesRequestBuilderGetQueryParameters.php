<?php

namespace MarketCanopy\Sdk\Client\V1\TeamChat\Channels\Item\Messages\Item\Replies;

/**
 * List replies in a thread (oldest first)
*/
class RepliesRequestBuilderGetQueryParameters 
{
    /**
     * @var float|null $limit 
    */
    public ?float $limit = null;
    
    /**
     * Instantiates a new RepliesRequestBuilderGetQueryParameters and sets the default values.
     * @param float|null $limit 
    */
    public function __construct(?float $limit = null) {
        $this->limit = $limit;
    }

}
