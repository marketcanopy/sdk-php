<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CreateSchedulingUserBooking implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $attendeeEmail The attendeeEmail property
    */
    private ?string $attendeeEmail = null;
    
    /**
     * @var string|null $attendeeName The attendeeName property
    */
    private ?string $attendeeName = null;
    
    /**
     * @var string|null $attendeePhone The attendee's phone number. Required when the host calls the attendee (`attendeePhoneRequired`).
    */
    private ?string $attendeePhone = null;
    
    /**
     * @var string|null $attendeeTimeZone The attendee's IANA timezone
    */
    private ?string $attendeeTimeZone = null;
    
    /**
     * @var string|null $eventTypeId The event type to book
    */
    private ?string $eventTypeId = null;
    
    /**
     * @var array<string>|null $guests Additional guests who should receive the calendar invitation
    */
    private ?array $guests = null;
    
    /**
     * @var string|null $notes Anything the attendee wants to add
    */
    private ?string $notes = null;
    
    /**
     * @var string|null $reservationUid The hold taken before details were collected, released once the booking exists. It does not reserve the time against a competing booking — conflicts are resolved when the booking is submitted.
    */
    private ?string $reservationUid = null;
    
    /**
     * @var string|null $start The chosen slot start, ISO 8601 instant
    */
    private ?string $start = null;
    
    /**
     * @var string|null $userId The user whose calendar to book on
    */
    private ?string $userId = null;
    
    /**
     * Instantiates a new CreateSchedulingUserBooking and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateSchedulingUserBooking
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateSchedulingUserBooking {
        return new CreateSchedulingUserBooking();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attendeeEmail property value. The attendeeEmail property
     * @return string|null
    */
    public function getAttendeeEmail(): ?string {
        return $this->attendeeEmail;
    }

    /**
     * Gets the attendeeName property value. The attendeeName property
     * @return string|null
    */
    public function getAttendeeName(): ?string {
        return $this->attendeeName;
    }

    /**
     * Gets the attendeePhone property value. The attendee's phone number. Required when the host calls the attendee (`attendeePhoneRequired`).
     * @return string|null
    */
    public function getAttendeePhone(): ?string {
        return $this->attendeePhone;
    }

    /**
     * Gets the attendeeTimeZone property value. The attendee's IANA timezone
     * @return string|null
    */
    public function getAttendeeTimeZone(): ?string {
        return $this->attendeeTimeZone;
    }

    /**
     * Gets the eventTypeId property value. The event type to book
     * @return string|null
    */
    public function getEventTypeId(): ?string {
        return $this->eventTypeId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attendeeEmail' => fn(ParseNode $n) => $o->setAttendeeEmail($n->getStringValue()),
            'attendeeName' => fn(ParseNode $n) => $o->setAttendeeName($n->getStringValue()),
            'attendeePhone' => fn(ParseNode $n) => $o->setAttendeePhone($n->getStringValue()),
            'attendeeTimeZone' => fn(ParseNode $n) => $o->setAttendeeTimeZone($n->getStringValue()),
            'eventTypeId' => fn(ParseNode $n) => $o->setEventTypeId($n->getStringValue()),
            'guests' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setGuests($val);
            },
            'notes' => fn(ParseNode $n) => $o->setNotes($n->getStringValue()),
            'reservationUid' => fn(ParseNode $n) => $o->setReservationUid($n->getStringValue()),
            'start' => fn(ParseNode $n) => $o->setStart($n->getStringValue()),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
        ];
    }

    /**
     * Gets the guests property value. Additional guests who should receive the calendar invitation
     * @return array<string>|null
    */
    public function getGuests(): ?array {
        return $this->guests;
    }

    /**
     * Gets the notes property value. Anything the attendee wants to add
     * @return string|null
    */
    public function getNotes(): ?string {
        return $this->notes;
    }

    /**
     * Gets the reservationUid property value. The hold taken before details were collected, released once the booking exists. It does not reserve the time against a competing booking — conflicts are resolved when the booking is submitted.
     * @return string|null
    */
    public function getReservationUid(): ?string {
        return $this->reservationUid;
    }

    /**
     * Gets the start property value. The chosen slot start, ISO 8601 instant
     * @return string|null
    */
    public function getStart(): ?string {
        return $this->start;
    }

    /**
     * Gets the userId property value. The user whose calendar to book on
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('attendeeEmail', $this->getAttendeeEmail());
        $writer->writeStringValue('attendeeName', $this->getAttendeeName());
        $writer->writeStringValue('attendeePhone', $this->getAttendeePhone());
        $writer->writeStringValue('attendeeTimeZone', $this->getAttendeeTimeZone());
        $writer->writeStringValue('eventTypeId', $this->getEventTypeId());
        $writer->writeCollectionOfPrimitiveValues('guests', $this->getGuests());
        $writer->writeStringValue('notes', $this->getNotes());
        $writer->writeStringValue('reservationUid', $this->getReservationUid());
        $writer->writeStringValue('start', $this->getStart());
        $writer->writeStringValue('userId', $this->getUserId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the attendeeEmail property value. The attendeeEmail property
     * @param string|null $value Value to set for the attendeeEmail property.
    */
    public function setAttendeeEmail(?string $value): void {
        $this->attendeeEmail = $value;
    }

    /**
     * Sets the attendeeName property value. The attendeeName property
     * @param string|null $value Value to set for the attendeeName property.
    */
    public function setAttendeeName(?string $value): void {
        $this->attendeeName = $value;
    }

    /**
     * Sets the attendeePhone property value. The attendee's phone number. Required when the host calls the attendee (`attendeePhoneRequired`).
     * @param string|null $value Value to set for the attendeePhone property.
    */
    public function setAttendeePhone(?string $value): void {
        $this->attendeePhone = $value;
    }

    /**
     * Sets the attendeeTimeZone property value. The attendee's IANA timezone
     * @param string|null $value Value to set for the attendeeTimeZone property.
    */
    public function setAttendeeTimeZone(?string $value): void {
        $this->attendeeTimeZone = $value;
    }

    /**
     * Sets the eventTypeId property value. The event type to book
     * @param string|null $value Value to set for the eventTypeId property.
    */
    public function setEventTypeId(?string $value): void {
        $this->eventTypeId = $value;
    }

    /**
     * Sets the guests property value. Additional guests who should receive the calendar invitation
     * @param array<string>|null $value Value to set for the guests property.
    */
    public function setGuests(?array $value): void {
        $this->guests = $value;
    }

    /**
     * Sets the notes property value. Anything the attendee wants to add
     * @param string|null $value Value to set for the notes property.
    */
    public function setNotes(?string $value): void {
        $this->notes = $value;
    }

    /**
     * Sets the reservationUid property value. The hold taken before details were collected, released once the booking exists. It does not reserve the time against a competing booking — conflicts are resolved when the booking is submitted.
     * @param string|null $value Value to set for the reservationUid property.
    */
    public function setReservationUid(?string $value): void {
        $this->reservationUid = $value;
    }

    /**
     * Sets the start property value. The chosen slot start, ISO 8601 instant
     * @param string|null $value Value to set for the start property.
    */
    public function setStart(?string $value): void {
        $this->start = $value;
    }

    /**
     * Sets the userId property value. The user whose calendar to book on
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

}
