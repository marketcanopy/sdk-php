<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ActivityData implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ActivityData_direction|null $direction The direction property
    */
    private ?ActivityData_direction $direction = null;
    
    /**
     * @var float|null $durationSec The durationSec property
    */
    private ?float $durationSec = null;
    
    /**
     * @var ActivityExternalRef|null $externalRef The externalRef property
    */
    private ?ActivityExternalRef $externalRef = null;
    
    /**
     * @var string|null $from The from property
    */
    private ?string $from = null;
    
    /**
     * @var string|null $outcome The outcome property
    */
    private ?string $outcome = null;
    
    /**
     * @var string|null $phoneNumber The phoneNumber property
    */
    private ?string $phoneNumber = null;
    
    /**
     * @var string|null $to The to property
    */
    private ?string $to = null;
    
    /**
     * Instantiates a new ActivityData and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityData
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityData {
        return new ActivityData();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the direction property value. The direction property
     * @return ActivityData_direction|null
    */
    public function getDirection(): ?ActivityData_direction {
        return $this->direction;
    }

    /**
     * Gets the durationSec property value. The durationSec property
     * @return float|null
    */
    public function getDurationSec(): ?float {
        return $this->durationSec;
    }

    /**
     * Gets the externalRef property value. The externalRef property
     * @return ActivityExternalRef|null
    */
    public function getExternalRef(): ?ActivityExternalRef {
        return $this->externalRef;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(ActivityData_direction::class)),
            'durationSec' => fn(ParseNode $n) => $o->setDurationSec($n->getFloatValue()),
            'externalRef' => fn(ParseNode $n) => $o->setExternalRef($n->getObjectValue([ActivityExternalRef::class, 'createFromDiscriminatorValue'])),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getStringValue()),
            'phoneNumber' => fn(ParseNode $n) => $o->setPhoneNumber($n->getStringValue()),
            'to' => fn(ParseNode $n) => $o->setTo($n->getStringValue()),
        ];
    }

    /**
     * Gets the from property value. The from property
     * @return string|null
    */
    public function getFrom(): ?string {
        return $this->from;
    }

    /**
     * Gets the outcome property value. The outcome property
     * @return string|null
    */
    public function getOutcome(): ?string {
        return $this->outcome;
    }

    /**
     * Gets the phoneNumber property value. The phoneNumber property
     * @return string|null
    */
    public function getPhoneNumber(): ?string {
        return $this->phoneNumber;
    }

    /**
     * Gets the to property value. The to property
     * @return string|null
    */
    public function getTo(): ?string {
        return $this->to;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeFloatValue('durationSec', $this->getDurationSec());
        $writer->writeObjectValue('externalRef', $this->getExternalRef());
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeStringValue('outcome', $this->getOutcome());
        $writer->writeStringValue('phoneNumber', $this->getPhoneNumber());
        $writer->writeStringValue('to', $this->getTo());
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
     * Sets the direction property value. The direction property
     * @param ActivityData_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?ActivityData_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the durationSec property value. The durationSec property
     * @param float|null $value Value to set for the durationSec property.
    */
    public function setDurationSec(?float $value): void {
        $this->durationSec = $value;
    }

    /**
     * Sets the externalRef property value. The externalRef property
     * @param ActivityExternalRef|null $value Value to set for the externalRef property.
    */
    public function setExternalRef(?ActivityExternalRef $value): void {
        $this->externalRef = $value;
    }

    /**
     * Sets the from property value. The from property
     * @param string|null $value Value to set for the from property.
    */
    public function setFrom(?string $value): void {
        $this->from = $value;
    }

    /**
     * Sets the outcome property value. The outcome property
     * @param string|null $value Value to set for the outcome property.
    */
    public function setOutcome(?string $value): void {
        $this->outcome = $value;
    }

    /**
     * Sets the phoneNumber property value. The phoneNumber property
     * @param string|null $value Value to set for the phoneNumber property.
    */
    public function setPhoneNumber(?string $value): void {
        $this->phoneNumber = $value;
    }

    /**
     * Sets the to property value. The to property
     * @param string|null $value Value to set for the to property.
    */
    public function setTo(?string $value): void {
        $this->to = $value;
    }

}
