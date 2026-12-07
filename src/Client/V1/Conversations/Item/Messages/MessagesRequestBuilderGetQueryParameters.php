<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\Item\Messages;

/**
 * Requires the API key permission `conversations.get`.
*/
class MessagesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $before Opaque cursor (base64url JSON `{ createdAt, _id }`) for the page before this one
    */
    public ?string $before = null;
    
    /**
     * @var float|null $limit Page size
    */
    public ?float $limit = null;
    
    /**
     * Instantiates a new MessagesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $before Opaque cursor (base64url JSON `{ createdAt, _id }`) for the page before this one
     * @param float|null $limit Page size
    */
    public function __construct(?string $before = null, ?float $limit = null) {
        $this->before = $before;
        $this->limit = $limit;
    }

}
