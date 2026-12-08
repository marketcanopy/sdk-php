<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CarrierMailingAddress implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $city City
    */
    private ?string $city = null;
    
    /**
     * @var string|null $line1 Street address line 1
    */
    private ?string $line1 = null;
    
    /**
     * @var string|null $line2 Street address line 2
    */
    private ?string $line2 = null;
    
    /**
     * @var string|null $postalCode Postal/ZIP code
    */
    private ?string $postalCode = null;
    
    /**
     * @var CarrierMailingAddress_state|null $state US state
    */
    private ?CarrierMailingAddress_state $state = null;
    
    /**
     * Instantiates a new CarrierMailingAddress and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CarrierMailingAddress
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CarrierMailingAddress {
        return new CarrierMailingAddress();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the city property value. City
     * @return string|null
    */
    public function getCity(): ?string {
        return $this->city;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'city' => fn(ParseNode $n) => $o->setCity($n->getStringValue()),
            'line1' => fn(ParseNode $n) => $o->setLine1($n->getStringValue()),
            'line2' => fn(ParseNode $n) => $o->setLine2($n->getStringValue()),
            'postalCode' => fn(ParseNode $n) => $o->setPostalCode($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(CarrierMailingAddress_state::class)),
        ];
    }

    /**
     * Gets the line1 property value. Street address line 1
     * @return string|null
    */
    public function getLine1(): ?string {
        return $this->line1;
    }

    /**
     * Gets the line2 property value. Street address line 2
     * @return string|null
    */
    public function getLine2(): ?string {
        return $this->line2;
    }

    /**
     * Gets the postalCode property value. Postal/ZIP code
     * @return string|null
    */
    public function getPostalCode(): ?string {
        return $this->postalCode;
    }

    /**
     * Gets the state property value. US state
     * @return CarrierMailingAddress_state|null
    */
    public function getState(): ?CarrierMailingAddress_state {
        return $this->state;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeStringValue('line1', $this->getLine1());
        $writer->writeStringValue('line2', $this->getLine2());
        $writer->writeStringValue('postalCode', $this->getPostalCode());
        $writer->writeEnumValue('state', $this->getState());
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
     * Sets the city property value. City
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
        $this->city = $value;
    }

    /**
     * Sets the line1 property value. Street address line 1
     * @param string|null $value Value to set for the line1 property.
    */
    public function setLine1(?string $value): void {
        $this->line1 = $value;
    }

    /**
     * Sets the line2 property value. Street address line 2
     * @param string|null $value Value to set for the line2 property.
    */
    public function setLine2(?string $value): void {
        $this->line2 = $value;
    }

    /**
     * Sets the postalCode property value. Postal/ZIP code
     * @param string|null $value Value to set for the postalCode property.
    */
    public function setPostalCode(?string $value): void {
        $this->postalCode = $value;
    }

    /**
     * Sets the state property value. US state
     * @param CarrierMailingAddress_state|null $value Value to set for the state property.
    */
    public function setState(?CarrierMailingAddress_state $value): void {
        $this->state = $value;
    }

}
