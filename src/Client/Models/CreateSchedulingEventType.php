<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateSchedulingEventType implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $address Where you meet. Required when hostingKind is in_person.
    */
    private ?string $address = null;
    
    /**
     * @var float|null $afterEventBuffer Buffer after, in minutes
    */
    private ?float $afterEventBuffer = null;
    
    /**
     * @var float|null $beforeEventBuffer Buffer before, in minutes
    */
    private ?float $beforeEventBuffer = null;
    
    /**
     * @var CreateSchedulingEventType_conferencingProvider|null $conferencingProvider Required when hostingKind is cal_conferencing
    */
    private ?CreateSchedulingEventType_conferencingProvider $conferencingProvider = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $eventSlug Public slug. Derived from the title when omitted.
    */
    private ?string $eventSlug = null;
    
    /**
     * @var CreateSchedulingEventType_hostingKind|null $hostingKind The hostingKind property
    */
    private ?CreateSchedulingEventType_hostingKind $hostingKind = null;
    
    /**
     * @var float|null $lengthInMinutes The lengthInMinutes property
    */
    private ?float $lengthInMinutes = null;
    
    /**
     * @var bool|null $listed Whether to offer this event type on the public booking page
    */
    private ?bool $listed = null;
    
    /**
     * @var float|null $minimumBookingNotice Minimum notice, in minutes
    */
    private ?float $minimumBookingNotice = null;
    
    /**
     * @var SchedulingEventTypePayment|null $payment What a visitor pays when they book. Left out, nothing.
    */
    private ?SchedulingEventTypePayment $payment = null;
    
    /**
     * @var string|null $phoneNumber With hostingKind phone: the number the attendee calls. Left out, you call the attendee, who is then asked for a number.
    */
    private ?string $phoneNumber = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new CreateSchedulingEventType and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setHostingKind(new CreateSchedulingEventType_hostingKind('market_canopy'));
        $this->setListed(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateSchedulingEventType
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateSchedulingEventType {
        return new CreateSchedulingEventType();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. Where you meet. Required when hostingKind is in_person.
     * @return string|null
    */
    public function getAddress(): ?string {
        return $this->address;
    }

    /**
     * Gets the afterEventBuffer property value. Buffer after, in minutes
     * @return float|null
    */
    public function getAfterEventBuffer(): ?float {
        return $this->afterEventBuffer;
    }

    /**
     * Gets the beforeEventBuffer property value. Buffer before, in minutes
     * @return float|null
    */
    public function getBeforeEventBuffer(): ?float {
        return $this->beforeEventBuffer;
    }

    /**
     * Gets the conferencingProvider property value. Required when hostingKind is cal_conferencing
     * @return CreateSchedulingEventType_conferencingProvider|null
    */
    public function getConferencingProvider(): ?CreateSchedulingEventType_conferencingProvider {
        return $this->conferencingProvider;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the eventSlug property value. Public slug. Derived from the title when omitted.
     * @return string|null
    */
    public function getEventSlug(): ?string {
        return $this->eventSlug;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getStringValue()),
            'afterEventBuffer' => fn(ParseNode $n) => $o->setAfterEventBuffer($n->getFloatValue()),
            'beforeEventBuffer' => fn(ParseNode $n) => $o->setBeforeEventBuffer($n->getFloatValue()),
            'conferencingProvider' => fn(ParseNode $n) => $o->setConferencingProvider($n->getEnumValue(CreateSchedulingEventType_conferencingProvider::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'eventSlug' => fn(ParseNode $n) => $o->setEventSlug($n->getStringValue()),
            'hostingKind' => fn(ParseNode $n) => $o->setHostingKind($n->getEnumValue(CreateSchedulingEventType_hostingKind::class)),
            'lengthInMinutes' => fn(ParseNode $n) => $o->setLengthInMinutes($n->getFloatValue()),
            'listed' => fn(ParseNode $n) => $o->setListed($n->getBooleanValue()),
            'minimumBookingNotice' => fn(ParseNode $n) => $o->setMinimumBookingNotice($n->getFloatValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([SchedulingEventTypePayment::class, 'createFromDiscriminatorValue'])),
            'phoneNumber' => fn(ParseNode $n) => $o->setPhoneNumber($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the hostingKind property value. The hostingKind property
     * @return CreateSchedulingEventType_hostingKind|null
    */
    public function getHostingKind(): ?CreateSchedulingEventType_hostingKind {
        return $this->hostingKind;
    }

    /**
     * Gets the lengthInMinutes property value. The lengthInMinutes property
     * @return float|null
    */
    public function getLengthInMinutes(): ?float {
        return $this->lengthInMinutes;
    }

    /**
     * Gets the listed property value. Whether to offer this event type on the public booking page
     * @return bool|null
    */
    public function getListed(): ?bool {
        return $this->listed;
    }

    /**
     * Gets the minimumBookingNotice property value. Minimum notice, in minutes
     * @return float|null
    */
    public function getMinimumBookingNotice(): ?float {
        return $this->minimumBookingNotice;
    }

    /**
     * Gets the payment property value. What a visitor pays when they book. Left out, nothing.
     * @return SchedulingEventTypePayment|null
    */
    public function getPayment(): ?SchedulingEventTypePayment {
        return $this->payment;
    }

    /**
     * Gets the phoneNumber property value. With hostingKind phone: the number the attendee calls. Left out, you call the attendee, who is then asked for a number.
     * @return string|null
    */
    public function getPhoneNumber(): ?string {
        return $this->phoneNumber;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('address', $this->getAddress());
        $writer->writeFloatValue('afterEventBuffer', $this->getAfterEventBuffer());
        $writer->writeFloatValue('beforeEventBuffer', $this->getBeforeEventBuffer());
        $writer->writeEnumValue('conferencingProvider', $this->getConferencingProvider());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('eventSlug', $this->getEventSlug());
        $writer->writeEnumValue('hostingKind', $this->getHostingKind());
        $writer->writeFloatValue('lengthInMinutes', $this->getLengthInMinutes());
        $writer->writeBooleanValue('listed', $this->getListed());
        $writer->writeFloatValue('minimumBookingNotice', $this->getMinimumBookingNotice());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('phoneNumber', $this->getPhoneNumber());
        $writer->writeStringValue('title', $this->getTitle());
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
     * Sets the address property value. Where you meet. Required when hostingKind is in_person.
     * @param string|null $value Value to set for the address property.
    */
    public function setAddress(?string $value): void {
        $this->address = $value;
    }

    /**
     * Sets the afterEventBuffer property value. Buffer after, in minutes
     * @param float|null $value Value to set for the afterEventBuffer property.
    */
    public function setAfterEventBuffer(?float $value): void {
        $this->afterEventBuffer = $value;
    }

    /**
     * Sets the beforeEventBuffer property value. Buffer before, in minutes
     * @param float|null $value Value to set for the beforeEventBuffer property.
    */
    public function setBeforeEventBuffer(?float $value): void {
        $this->beforeEventBuffer = $value;
    }

    /**
     * Sets the conferencingProvider property value. Required when hostingKind is cal_conferencing
     * @param CreateSchedulingEventType_conferencingProvider|null $value Value to set for the conferencingProvider property.
    */
    public function setConferencingProvider(?CreateSchedulingEventType_conferencingProvider $value): void {
        $this->conferencingProvider = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the eventSlug property value. Public slug. Derived from the title when omitted.
     * @param string|null $value Value to set for the eventSlug property.
    */
    public function setEventSlug(?string $value): void {
        $this->eventSlug = $value;
    }

    /**
     * Sets the hostingKind property value. The hostingKind property
     * @param CreateSchedulingEventType_hostingKind|null $value Value to set for the hostingKind property.
    */
    public function setHostingKind(?CreateSchedulingEventType_hostingKind $value): void {
        $this->hostingKind = $value;
    }

    /**
     * Sets the lengthInMinutes property value. The lengthInMinutes property
     * @param float|null $value Value to set for the lengthInMinutes property.
    */
    public function setLengthInMinutes(?float $value): void {
        $this->lengthInMinutes = $value;
    }

    /**
     * Sets the listed property value. Whether to offer this event type on the public booking page
     * @param bool|null $value Value to set for the listed property.
    */
    public function setListed(?bool $value): void {
        $this->listed = $value;
    }

    /**
     * Sets the minimumBookingNotice property value. Minimum notice, in minutes
     * @param float|null $value Value to set for the minimumBookingNotice property.
    */
    public function setMinimumBookingNotice(?float $value): void {
        $this->minimumBookingNotice = $value;
    }

    /**
     * Sets the payment property value. What a visitor pays when they book. Left out, nothing.
     * @param SchedulingEventTypePayment|null $value Value to set for the payment property.
    */
    public function setPayment(?SchedulingEventTypePayment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the phoneNumber property value. With hostingKind phone: the number the attendee calls. Left out, you call the attendee, who is then asked for a number.
     * @param string|null $value Value to set for the phoneNumber property.
    */
    public function setPhoneNumber(?string $value): void {
        $this->phoneNumber = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
