<?php

namespace MarketCanopy\Sdk\Client\V1\Scheduling\Me\Bookings;

/**
 * The current user's upcoming bookings
*/
class BookingsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $afterStart Only bookings starting at or after this instant
    */
    public ?string $afterStart = null;
    
    /**
     * @var string|null $attendeeEmail Filter by an attendee's email
    */
    public ?string $attendeeEmail = null;
    
    /**
     * @var string|null $attendeeName Filter by an attendee's name
    */
    public ?string $attendeeName = null;
    
    /**
     * @var string|null $beforeEnd Only bookings ending at or before this instant
    */
    public ?string $beforeEnd = null;
    
    /**
     * @var string|null $bookingUid Filter by booking UID
    */
    public ?string $bookingUid = null;
    
    /**
     * @var float|null $eventTypeId Filter by Cal's event type ID
    */
    public ?float $eventTypeId = null;
    
    /**
     * @var GetStatusQueryParameterType|null $status 
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * @var float|null $take Maximum bookings to return
    */
    public ?float $take = null;
    
    /**
     * Instantiates a new BookingsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $afterStart Only bookings starting at or after this instant
     * @param string|null $attendeeEmail Filter by an attendee's email
     * @param string|null $attendeeName Filter by an attendee's name
     * @param string|null $beforeEnd Only bookings ending at or before this instant
     * @param string|null $bookingUid Filter by booking UID
     * @param float|null $eventTypeId Filter by Cal's event type ID
     * @param GetStatusQueryParameterType|null $status 
     * @param float|null $take Maximum bookings to return
    */
    public function __construct(?string $afterStart = null, ?string $attendeeEmail = null, ?string $attendeeName = null, ?string $beforeEnd = null, ?string $bookingUid = null, ?float $eventTypeId = null, ?GetStatusQueryParameterType $status = null, ?float $take = null) {
        $this->afterStart = $afterStart;
        $this->attendeeEmail = $attendeeEmail;
        $this->attendeeName = $attendeeName;
        $this->beforeEnd = $beforeEnd;
        $this->bookingUid = $bookingUid;
        $this->eventTypeId = $eventTypeId;
        $this->status = $status;
        $this->take = $take;
    }

}
