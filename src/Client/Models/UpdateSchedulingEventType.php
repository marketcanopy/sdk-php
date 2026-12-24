<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateSchedulingEventType implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $address The address property
    */
    private ?string $address = null;
    
    /**
     * @var float|null $afterEventBuffer The afterEventBuffer property
    */
    private ?float $afterEventBuffer = null;
    
    /**
     * @var float|null $beforeEventBuffer The beforeEventBuffer property
    */
    private ?float $beforeEventBuffer = null;
    
    /**
     * @var UpdateSchedulingEventType_conferencingProvider|null $conferencingProvider The conferencingProvider property
    */
    private ?UpdateSchedulingEventType_conferencingProvider $conferencingProvider = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $eventSlug The eventSlug property
    */
    private ?string $eventSlug = null;
    
    /**
     * @var UpdateSchedulingEventType_hostingKind|null $hostingKind The hostingKind property
    */
    private ?UpdateSchedulingEventType_hostingKind $hostingKind = null;
    
    /**
     * @var float|null $lengthInMinutes The lengthInMinutes property
    */
    private ?float $lengthInMinutes = null;
    
    /**
     * @var bool|null $listed The listed property
    */
    private ?bool $listed = null;
    
    /**
     * @var float|null $minimumBookingNotice The minimumBookingNotice property
    */
    private ?float $minimumBookingNotice = null;
    
    /**
     * @var UpdateSchedulingEventType_payment|null $payment What a visitor pays when they book, replaced as a whole. Null takes payment off.
    */
    private ?UpdateSchedulingEventType_payment $payment = null;
    
    /**
     * @var string|null $phoneNumber With hostingKind phone: the number the attendee calls. Null when you call the attendee instead.
    */
    private ?string $phoneNumber = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new UpdateSchedulingEventType and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateSchedulingEventType
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateSchedulingEventType {
        return new UpdateSchedulingEventType();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. The address property
     * @return string|null
    */
    public function getAddress(): ?string {
        return $this->address;
    }

    /**
     * Gets the afterEventBuffer property value. The afterEventBuffer property
     * @return float|null
    */
    public function getAfterEventBuffer(): ?float {
        return $this->afterEventBuffer;
    }

    /**
     * Gets the beforeEventBuffer property value. The beforeEventBuffer property
     * @return float|null
    */
    public function getBeforeEventBuffer(): ?float {
        return $this->beforeEventBuffer;
    }

    /**
     * Gets the conferencingProvider property value. The conferencingProvider property
     * @return UpdateSchedulingEventType_conferencingProvider|null
    */
    public function getConferencingProvider(): ?UpdateSchedulingEventType_conferencingProvider {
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
     * Gets the eventSlug property value. The eventSlug property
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
            'conferencingProvider' => fn(ParseNode $n) => $o->setConferencingProvider($n->getEnumValue(UpdateSchedulingEventType_conferencingProvider::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'eventSlug' => fn(ParseNode $n) => $o->setEventSlug($n->getStringValue()),
            'hostingKind' => fn(ParseNode $n) => $o->setHostingKind($n->getEnumValue(UpdateSchedulingEventType_hostingKind::class)),
            'lengthInMinutes' => fn(ParseNode $n) => $o->setLengthInMinutes($n->getFloatValue()),
            'listed' => fn(ParseNode $n) => $o->setListed($n->getBooleanValue()),
            'minimumBookingNotice' => fn(ParseNode $n) => $o->setMinimumBookingNotice($n->getFloatValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([UpdateSchedulingEventType_payment::class, 'createFromDiscriminatorValue'])),
            'phoneNumber' => fn(ParseNode $n) => $o->setPhoneNumber($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the hostingKind property value. The hostingKind property
     * @return UpdateSchedulingEventType_hostingKind|null
    */
    public function getHostingKind(): ?UpdateSchedulingEventType_hostingKind {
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
     * Gets the listed property value. The listed property
     * @return bool|null
    */
    public function getListed(): ?bool {
        return $this->listed;
    }

    /**
     * Gets the minimumBookingNotice property value. The minimumBookingNotice property
     * @return float|null
    */
    public function getMinimumBookingNotice(): ?float {
        return $this->minimumBookingNotice;
    }

    /**
     * Gets the payment property value. What a visitor pays when they book, replaced as a whole. Null takes payment off.
     * @return UpdateSchedulingEventType_payment|null
    */
    public function getPayment(): ?UpdateSchedulingEventType_payment {
        return $this->payment;
    }

    /**
     * Gets the phoneNumber property value. With hostingKind phone: the number the attendee calls. Null when you call the attendee instead.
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
     * Sets the address property value. The address property
     * @param string|null $value Value to set for the address property.
    */
    public function setAddress(?string $value): void {
        $this->address = $value;
    }

    /**
     * Sets the afterEventBuffer property value. The afterEventBuffer property
     * @param float|null $value Value to set for the afterEventBuffer property.
    */
    public function setAfterEventBuffer(?float $value): void {
        $this->afterEventBuffer = $value;
    }

    /**
     * Sets the beforeEventBuffer property value. The beforeEventBuffer property
     * @param float|null $value Value to set for the beforeEventBuffer property.
    */
    public function setBeforeEventBuffer(?float $value): void {
        $this->beforeEventBuffer = $value;
    }

    /**
     * Sets the conferencingProvider property value. The conferencingProvider property
     * @param UpdateSchedulingEventType_conferencingProvider|null $value Value to set for the conferencingProvider property.
    */
    public function setConferencingProvider(?UpdateSchedulingEventType_conferencingProvider $value): void {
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
     * Sets the eventSlug property value. The eventSlug property
     * @param string|null $value Value to set for the eventSlug property.
    */
    public function setEventSlug(?string $value): void {
        $this->eventSlug = $value;
    }

    /**
     * Sets the hostingKind property value. The hostingKind property
     * @param UpdateSchedulingEventType_hostingKind|null $value Value to set for the hostingKind property.
    */
    public function setHostingKind(?UpdateSchedulingEventType_hostingKind $value): void {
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
     * Sets the listed property value. The listed property
     * @param bool|null $value Value to set for the listed property.
    */
    public function setListed(?bool $value): void {
        $this->listed = $value;
    }

    /**
     * Sets the minimumBookingNotice property value. The minimumBookingNotice property
     * @param float|null $value Value to set for the minimumBookingNotice property.
    */
    public function setMinimumBookingNotice(?float $value): void {
        $this->minimumBookingNotice = $value;
    }

    /**
     * Sets the payment property value. What a visitor pays when they book, replaced as a whole. Null takes payment off.
     * @param UpdateSchedulingEventType_payment|null $value Value to set for the payment property.
    */
    public function setPayment(?UpdateSchedulingEventType_payment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the phoneNumber property value. With hostingKind phone: the number the attendee calls. Null when you call the attendee instead.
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
