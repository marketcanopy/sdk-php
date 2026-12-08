<?php

namespace MarketCanopy\Sdk\Client\V1\TeamChat\Channels\Item\Messages;

/**
 * List channel history (newest first)
*/
class MessagesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $before Opaque cursor from a previous page (base64url)
    */
    public ?string $before = null;
    
    /**
     * @var float|null $limit 
    */
    public ?float $limit = null;
    
    /**
     * Instantiates a new MessagesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $before Opaque cursor from a previous page (base64url)
     * @param float|null $limit 
    */
    public function __construct(?string $before = null, ?float $limit = null) {
        $this->before = $before;
        $this->limit = $limit;
    }

}
