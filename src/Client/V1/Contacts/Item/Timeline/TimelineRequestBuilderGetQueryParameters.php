<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Item\Timeline;

use DateTime;

/**
 * Every interaction with this contact, newest first: calls, meetings, notes and other activities, texts, chats and email messages on the contact's conversations, emails sent to the contact, and tasks linked to it. Each item has a kind, a direction (inbound, outbound or internal), a time, a short preview and a ref to open it. Page with `before` = the previous page's `nextBefore`; filter with `direction`.Requires the API key permissions `contacts.get` and `conversations.get`.
*/
class TimelineRequestBuilderGetQueryParameters 
{
    /**
     * @var DateTime|null $before Items strictly older than this time: the previous page’s `nextBefore`.
    */
    public ?DateTime $before = null;
    
    /**
     * @var GetDirectionQueryParameterType|null $direction 
    */
    public ?GetDirectionQueryParameterType $direction = null;
    
    /**
     * @var float|null $limit 
    */
    public ?float $limit = null;
    
    /**
     * Instantiates a new TimelineRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $before Items strictly older than this time: the previous page’s `nextBefore`.
     * @param GetDirectionQueryParameterType|null $direction 
     * @param float|null $limit 
    */
    public function __construct(?DateTime $before = null, ?GetDirectionQueryParameterType $direction = null, ?float $limit = null) {
        $this->before = $before;
        $this->direction = $direction;
        $this->limit = $limit;
    }

}
