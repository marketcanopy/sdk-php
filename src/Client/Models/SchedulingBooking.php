<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class SchedulingBooking implements AdditionalDataHolder, Parsable 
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
     * @var string|null $attendeePhone The attendeePhone property
    */
    private ?string $attendeePhone = null;
    
    /**
     * @var array<SchedulingBookingPerson>|null $attendees The attendees property
    */
    private ?array $attendees = null;
    
    /**
     * @var string|null $attendeeTimeZone The attendeeTimeZone property
    */
    private ?string $attendeeTimeZone = null;
    
    /**
     * @var SchedulingBooking_conferencingProvider|null $conferencingProvider The conferencingProvider property
    */
    private ?SchedulingBooking_conferencingProvider $conferencingProvider = null;
    
    /**
     * @var string|null $description Booking description
    */
    private ?string $description = null;
    
    /**
     * @var string|null $end End, ISO 8601 instant
    */
    private ?string $end = null;
    
    /**
     * @var array<string>|null $guests The guests property
    */
    private ?array $guests = null;
    
    /**
     * @var SchedulingBooking_hostingKind|null $hostingKind The hostingKind property
    */
    private ?SchedulingBooking_hostingKind $hostingKind = null;
    
    /**
     * @var string|null $hostName Host display name
    */
    private ?string $hostName = null;
    
    /**
     * @var array<SchedulingBookingPerson>|null $hosts The hosts property
    */
    private ?array $hosts = null;
    
    /**
     * @var string|null $location The join link, the address, or the phone number to call; see `hostingKind`
    */
    private ?string $location = null;
    
    /**
     * @var string|null $meetingUrl Conference URL for the meeting
    */
    private ?string $meetingUrl = null;
    
    /**
     * @var SchedulingBookingPayment|null $payment The payment property
    */
    private ?SchedulingBookingPayment $payment = null;
    
    /**
     * @var string|null $start Start, ISO 8601 instant
    */
    private ?string $start = null;
    
    /**
     * @var string|null $status The status property
    */
    private ?string $status = null;
    
    /**
     * @var string|null $title Booking title
    */
    private ?string $title = null;
    
    /**
     * @var string|null $uid Booking identifier used in the manage URL
    */
    private ?string $uid = null;
    
    /**
     * Instantiates a new SchedulingBooking and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SchedulingBooking
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SchedulingBooking {
        return new SchedulingBooking();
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
     * Gets the attendeePhone property value. The attendeePhone property
     * @return string|null
    */
    public function getAttendeePhone(): ?string {
        return $this->attendeePhone;
    }

    /**
     * Gets the attendees property value. The attendees property
     * @return array<SchedulingBookingPerson>|null
    */
    public function getAttendees(): ?array {
        return $this->attendees;
    }

    /**
     * Gets the attendeeTimeZone property value. The attendeeTimeZone property
     * @return string|null
    */
    public function getAttendeeTimeZone(): ?string {
        return $this->attendeeTimeZone;
    }

    /**
     * Gets the conferencingProvider property value. The conferencingProvider property
     * @return SchedulingBooking_conferencingProvider|null
    */
    public function getConferencingProvider(): ?SchedulingBooking_conferencingProvider {
        return $this->conferencingProvider;
    }

    /**
     * Gets the description property value. Booking description
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the end property value. End, ISO 8601 instant
     * @return string|null
    */
    public function getEnd(): ?string {
        return $this->end;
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
            'attendees' => fn(ParseNode $n) => $o->setAttendees($n->getCollectionOfObjectValues([SchedulingBookingPerson::class, 'createFromDiscriminatorValue'])),
            'attendeeTimeZone' => fn(ParseNode $n) => $o->setAttendeeTimeZone($n->getStringValue()),
            'conferencingProvider' => fn(ParseNode $n) => $o->setConferencingProvider($n->getEnumValue(SchedulingBooking_conferencingProvider::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'end' => fn(ParseNode $n) => $o->setEnd($n->getStringValue()),
            'guests' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setGuests($val);
            },
            'hostingKind' => fn(ParseNode $n) => $o->setHostingKind($n->getEnumValue(SchedulingBooking_hostingKind::class)),
            'hostName' => fn(ParseNode $n) => $o->setHostName($n->getStringValue()),
            'hosts' => fn(ParseNode $n) => $o->setHosts($n->getCollectionOfObjectValues([SchedulingBookingPerson::class, 'createFromDiscriminatorValue'])),
            'location' => fn(ParseNode $n) => $o->setLocation($n->getStringValue()),
            'meetingUrl' => fn(ParseNode $n) => $o->setMeetingUrl($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([SchedulingBookingPayment::class, 'createFromDiscriminatorValue'])),
            'start' => fn(ParseNode $n) => $o->setStart($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'uid' => fn(ParseNode $n) => $o->setUid($n->getStringValue()),
        ];
    }

    /**
     * Gets the guests property value. The guests property
     * @return array<string>|null
    */
    public function getGuests(): ?array {
        return $this->guests;
    }

    /**
     * Gets the hostingKind property value. The hostingKind property
     * @return SchedulingBooking_hostingKind|null
    */
    public function getHostingKind(): ?SchedulingBooking_hostingKind {
        return $this->hostingKind;
    }

    /**
     * Gets the hostName property value. Host display name
     * @return string|null
    */
    public function getHostName(): ?string {
        return $this->hostName;
    }

    /**
     * Gets the hosts property value. The hosts property
     * @return array<SchedulingBookingPerson>|null
    */
    public function getHosts(): ?array {
        return $this->hosts;
    }

    /**
     * Gets the location property value. The join link, the address, or the phone number to call; see `hostingKind`
     * @return string|null
    */
    public function getLocation(): ?string {
        return $this->location;
    }

    /**
     * Gets the meetingUrl property value. Conference URL for the meeting
     * @return string|null
    */
    public function getMeetingUrl(): ?string {
        return $this->meetingUrl;
    }

    /**
     * Gets the payment property value. The payment property
     * @return SchedulingBookingPayment|null
    */
    public function getPayment(): ?SchedulingBookingPayment {
        return $this->payment;
    }

    /**
     * Gets the start property value. Start, ISO 8601 instant
     * @return string|null
    */
    public function getStart(): ?string {
        return $this->start;
    }

    /**
     * Gets the status property value. The status property
     * @return string|null
    */
    public function getStatus(): ?string {
        return $this->status;
    }

    /**
     * Gets the title property value. Booking title
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the uid property value. Booking identifier used in the manage URL
     * @return string|null
    */
    public function getUid(): ?string {
        return $this->uid;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('attendeeEmail', $this->getAttendeeEmail());
        $writer->writeStringValue('attendeeName', $this->getAttendeeName());
        $writer->writeStringValue('attendeePhone', $this->getAttendeePhone());
        $writer->writeCollectionOfObjectValues('attendees', $this->getAttendees());
        $writer->writeStringValue('attendeeTimeZone', $this->getAttendeeTimeZone());
        $writer->writeEnumValue('conferencingProvider', $this->getConferencingProvider());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('end', $this->getEnd());
        $writer->writeCollectionOfPrimitiveValues('guests', $this->getGuests());
        $writer->writeEnumValue('hostingKind', $this->getHostingKind());
        $writer->writeStringValue('hostName', $this->getHostName());
        $writer->writeCollectionOfObjectValues('hosts', $this->getHosts());
        $writer->writeStringValue('location', $this->getLocation());
        $writer->writeStringValue('meetingUrl', $this->getMeetingUrl());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('start', $this->getStart());
        $writer->writeStringValue('status', $this->getStatus());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeStringValue('uid', $this->getUid());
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
     * Sets the attendeePhone property value. The attendeePhone property
     * @param string|null $value Value to set for the attendeePhone property.
    */
    public function setAttendeePhone(?string $value): void {
        $this->attendeePhone = $value;
    }

    /**
     * Sets the attendees property value. The attendees property
     * @param array<SchedulingBookingPerson>|null $value Value to set for the attendees property.
    */
    public function setAttendees(?array $value): void {
        $this->attendees = $value;
    }

    /**
     * Sets the attendeeTimeZone property value. The attendeeTimeZone property
     * @param string|null $value Value to set for the attendeeTimeZone property.
    */
    public function setAttendeeTimeZone(?string $value): void {
        $this->attendeeTimeZone = $value;
    }

    /**
     * Sets the conferencingProvider property value. The conferencingProvider property
     * @param SchedulingBooking_conferencingProvider|null $value Value to set for the conferencingProvider property.
    */
    public function setConferencingProvider(?SchedulingBooking_conferencingProvider $value): void {
        $this->conferencingProvider = $value;
    }

    /**
     * Sets the description property value. Booking description
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the end property value. End, ISO 8601 instant
     * @param string|null $value Value to set for the end property.
    */
    public function setEnd(?string $value): void {
        $this->end = $value;
    }

    /**
     * Sets the guests property value. The guests property
     * @param array<string>|null $value Value to set for the guests property.
    */
    public function setGuests(?array $value): void {
        $this->guests = $value;
    }

    /**
     * Sets the hostingKind property value. The hostingKind property
     * @param SchedulingBooking_hostingKind|null $value Value to set for the hostingKind property.
    */
    public function setHostingKind(?SchedulingBooking_hostingKind $value): void {
        $this->hostingKind = $value;
    }

    /**
     * Sets the hostName property value. Host display name
     * @param string|null $value Value to set for the hostName property.
    */
    public function setHostName(?string $value): void {
        $this->hostName = $value;
    }

    /**
     * Sets the hosts property value. The hosts property
     * @param array<SchedulingBookingPerson>|null $value Value to set for the hosts property.
    */
    public function setHosts(?array $value): void {
        $this->hosts = $value;
    }

    /**
     * Sets the location property value. The join link, the address, or the phone number to call; see `hostingKind`
     * @param string|null $value Value to set for the location property.
    */
    public function setLocation(?string $value): void {
        $this->location = $value;
    }

    /**
     * Sets the meetingUrl property value. Conference URL for the meeting
     * @param string|null $value Value to set for the meetingUrl property.
    */
    public function setMeetingUrl(?string $value): void {
        $this->meetingUrl = $value;
    }

    /**
     * Sets the payment property value. The payment property
     * @param SchedulingBookingPayment|null $value Value to set for the payment property.
    */
    public function setPayment(?SchedulingBookingPayment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the start property value. Start, ISO 8601 instant
     * @param string|null $value Value to set for the start property.
    */
    public function setStart(?string $value): void {
        $this->start = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param string|null $value Value to set for the status property.
    */
    public function setStatus(?string $value): void {
        $this->status = $value;
    }

    /**
     * Sets the title property value. Booking title
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the uid property value. Booking identifier used in the manage URL
     * @param string|null $value Value to set for the uid property.
    */
    public function setUid(?string $value): void {
        $this->uid = $value;
    }

}
