<?php

namespace MarketCanopy\Sdk\Client\V1\Audit\Events;

use DateTime;

/**
 * Requires the API key permission `audit.events.get`.
*/
class EventsRequestBuilderGetQueryParameters 
{
    /**
     * @var GetActionQueryParameterType|null $action 
    */
    public ?GetActionQueryParameterType $action = null;
    
    /**
     * @var string|null $actorUserId 
    */
    public ?string $actorUserId = null;
    
    /**
     * @var string|null $cursor Opaque continuation token from the previous page. Keyset-based, so a page never shifts under a reader while new events are appended.
    */
    public ?string $cursor = null;
    
    /**
     * @var float|null $limit 
    */
    public ?float $limit = null;
    
    /**
     * @var DateTime|null $occurredFrom Inclusive lower bound on occurredAt (ISO 8601)
    */
    public ?DateTime $occurredFrom = null;
    
    /**
     * @var DateTime|null $occurredTo Exclusive upper bound on occurredAt (ISO 8601)
    */
    public ?DateTime $occurredTo = null;
    
    /**
     * @var string|null $organizationId Organization whose events to read. Platform super admins only; every other caller reads their own active organization.
    */
    public ?string $organizationId = null;
    
    /**
     * @var string|null $subjectId 
    */
    public ?string $subjectId = null;
    
    /**
     * @var string|null $subjectType 
    */
    public ?string $subjectType = null;
    
    /**
     * Instantiates a new EventsRequestBuilderGetQueryParameters and sets the default values.
     * @param GetActionQueryParameterType|null $action 
     * @param string|null $actorUserId 
     * @param string|null $cursor Opaque continuation token from the previous page. Keyset-based, so a page never shifts under a reader while new events are appended.
     * @param float|null $limit 
     * @param DateTime|null $occurredFrom Inclusive lower bound on occurredAt (ISO 8601)
     * @param DateTime|null $occurredTo Exclusive upper bound on occurredAt (ISO 8601)
     * @param string|null $organizationId Organization whose events to read. Platform super admins only; every other caller reads their own active organization.
     * @param string|null $subjectId 
     * @param string|null $subjectType 
    */
    public function __construct(?GetActionQueryParameterType $action = null, ?string $actorUserId = null, ?string $cursor = null, ?float $limit = null, ?DateTime $occurredFrom = null, ?DateTime $occurredTo = null, ?string $organizationId = null, ?string $subjectId = null, ?string $subjectType = null) {
        $this->action = $action;
        $this->actorUserId = $actorUserId;
        $this->cursor = $cursor;
        $this->limit = $limit;
        $this->occurredFrom = $occurredFrom;
        $this->occurredTo = $occurredTo;
        $this->organizationId = $organizationId;
        $this->subjectId = $subjectId;
        $this->subjectType = $subjectType;
    }

}
